<?php

namespace App\Http\Controllers;

use DB;
use App\Models\Category;
use App\Models\Offer;
use App\Models\Product;
use App\Models\User;
use App\Models\Wishlist;
use App\Notifications\AcceptNotifications;
use App\Notifications\Notifications;
use App\Notifications\RejectedNotifications;
use App\Notifications\ExchangeStatusNotification;
use App\Support\Notify;
use Illuminate\Http\Request;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;


class OffersController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $wishlists = Wishlist::where('user_id', auth()->user()->id)->withCount('products')->get();

        if (Auth::check()) {
            $listproducts = Product::where('user_id', auth()->user()->id)->where('status', 'active')->get();
        } else {
            $listproducts = null;
        }

        $offers = Offer::with(['user', 'product', 'acceptor', 'sendproduct'])
            ->orderBy('created_at', 'desc')
            ->where('acceptor', auth()->user()->id)
            ->get();

        $sendoffers = Offer::with(['user', 'product', 'acceptor', 'sendproduct'])
            ->orderBy('created_at', 'desc')
            ->where('user_id', auth()->user()->id)
            ->get();


        return view('offers.index', compact('offers', 'sendoffers', 'listproducts', 'wishlists'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'sendproduct_id' => 'required|exists:products,id',
            'product_id' => 'required|exists:products,id',
        ], [
            'sendproduct_id.required' => 'Izaberi koju svoju stvar nudiš zauzvrat.',
        ]);

        $wanted = Product::with('user')->findOrFail($request->product_id);
        $offered = Product::findOrFail($request->sendproduct_id);

        if ((int) $offered->user_id !== (int) auth()->id()) {
            abort(403, 'Možeš da ponudiš samo svoj oglas.');
        }
        if ((int) $wanted->user_id === (int) auth()->id()) {
            toast('Ne možeš da ponudiš razmenu za svoj oglas.', 'error');
            return back();
        }
        if (($wanted->status ?? 'active') !== 'active' || ($offered->status ?? 'active') !== 'active') {
            toast('Jedan od oglasa više nije dostupan za razmenu.', 'error');
            return back();
        }

        // Primalac i njegovi podaci uvek dolaze iz oglasa, ne iz forme
        $request->merge([
            'acceptor' => $wanted->user_id,
            'acceptorName' => optional($wanted->user)->firstName ?? '',
            'acceptorNumber' => optional($wanted->user)->phone ?? '',
        ]);

        // Check if an offer already exists between these users for these specific products
        $existingOffer = Offer::where(function ($query) use ($request) {
            $query->where('user_id', auth()->id())
                  ->where('acceptor', $request->acceptor)
                  ->where('product_id', $request->product_id)
                  ->where('sendproduct_id', $request->sendproduct_id);
        })->orWhere(function ($query) use ($request) {
            $query->where('user_id', $request->acceptor)
                  ->where('acceptor', auth()->id())
                  ->where('product_id', $request->sendproduct_id)
                  ->where('sendproduct_id', $request->product_id);
        })->where('accepted', 0)->first();

        if ($existingOffer) {
            toast('Već ste poslali zahtev za razmenu ovih proizvoda sa ovim korisnikom!', 'error');
            return back();
        }

        $offer = new Offer();
        $offer->user_id = auth()->id();
        $offer->sendproduct_id = $request->sendproduct_id;
        $offer->product_id = $request->product_id;
        $offer->acceptor = $request->acceptor;
        $offer->acceptorName = $request->acceptorName;
        $offer->acceptorNumber = $request->acceptorNumber;
        $offer->accepted = 0;
        $offer->sendaccepted = 0;
        $offer->save();

        $user = User::find($offer->acceptor);
        if ($user) {
            Notify::send($user, new Notifications($offer, auth()->user()));
        }

        toast('Vaš zahtev je uspešno poslat!', 'success');
        return back();
    }



    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $offers = $this->offerFor($id, 'acceptor');
        if ((int) $offers->accepted !== 0) {
            return redirect('/offers');
        }
        $offers->accepted = 1;
        $offers->sendaccepted = 1;
        $offers->save();
        toast('Uspešno ste prihvatili zahtev. Kontaktirajte korisnika radi uspešne razmene. Srećno!', 'success');
        $user = User::find($offers->user_id);
        if ($user) {
            Notify::send($user, new AcceptNotifications($offers, auth()->user()));
        }
        return redirect('/offers');
    }

    public function rejected(Request $request, $id)
    {
        $offers = $this->offerFor($id, 'acceptor');
        if ((int) $offers->accepted !== 0) {
            return redirect('/offers');
        }
        $offers->accepted = 2;
        $offers->sendaccepted = 2;
        $offers->save();
        toast('Zahtev je odbijen!', 'error');
        $user = User::find($offers->user_id);
        if ($user) {
            Notify::send($user, new RejectedNotifications($offers, auth()->user()));
        }
        return redirect('/offers');
    }

    public function confirmation(Request $request, $id)
    {
        $offers = $this->offerFor($id, 'acceptor');
        if ((int) $offers->accepted !== 1 || !$offers->product) {
            return redirect('/offers');
        }
        $offers->accepted = 3;
        $offers->save();
        toast('Čestitamo! Uspešna zamena! ', 'success');
        $user = User::find($offers->user_id);
        Notify::send($user, new ExchangeStatusNotification($offers, auth()->user(), true));

        // Dodavanje novih vrednosti na postojeće
        $user->struja += $offers->product->struja;
        $user->voda += $offers->product->voda;
        $user->co2 += $offers->product->co2;
        
        $user->save();

        // Mark products as inactive after successful swap
        if ($offers->product) {
            $offers->product->update(['status' => 'inactive']);
        }
        if ($offers->sendproduct) {
            $offers->sendproduct->update(['status' => 'inactive']);
        }

        return redirect('/offers');
    }
    public function confirmation_sendoffer(Request $request, $id)
    {
        $offers = $this->offerFor($id, 'offerer');
        if ((int) $offers->sendaccepted !== 1 || !$offers->sendproduct) {
            return redirect('/sendOffers');
        }
        $offers->sendaccepted = 3;
        $offers->save();
        toast('Čestitamo! Uspešna zamena! ', 'success');
        $user = User::find($offers->acceptor);
        Notify::send($user, new ExchangeStatusNotification($offers, auth()->user(), true));
        $user->struja += $offers->sendproduct->struja;
        $user->voda += $offers->sendproduct->voda;
        $user->co2 += $offers->sendproduct->co2;

        $user->save();

        // Mark products as inactive after successful swap
        if ($offers->product) {
            $offers->product->update(['status' => 'inactive']);
        }
        if ($offers->sendproduct) {
            $offers->sendproduct->update(['status' => 'inactive']);
        }

        return redirect('/sendOffers');
    }

    public function canceled(Request $request, $id)
    {
        $offers = $this->offerFor($id, 'acceptor');
        if ((int) $offers->accepted !== 1) {
            return redirect('/offers');
        }
        $offers->accepted = 4;
        $offers->save();
        Notify::send(User::find($offers->user_id), new ExchangeStatusNotification($offers, auth()->user(), false));
        toast('Zamena neuspešna!', 'error');
        return redirect('/offers');
    }

    public function canceled_sendoffer(Request $request, $id)
    {
        $offers = $this->offerFor($id, 'offerer');
        if ((int) $offers->sendaccepted !== 1) {
            return redirect('/sendOffers');
        }
        $offers->sendaccepted = 4;
        $offers->save();
        Notify::send(User::find($offers->acceptor), new ExchangeStatusNotification($offers, auth()->user(), false));
        toast('Zamena neuspešna!', 'error');
        return redirect('/sendOffers');
    }

    public function markAllAsRead()
    {
        auth()->user()->unreadNotifications->markAsRead();
        return redirect()->back();
    }

    public function markAsRead($notificationId)
    {
        $notification = auth()->user()->notifications()->findOrFail($notificationId);
        $notification->markAsRead();
        return redirect('/offers');
    }

    public function offer_archived(Request $request, $id)
    {
        $offers = $this->offerFor($id, 'acceptor');
        $offers->offer_archived = 1;
        $offers->save();
        toast('Uklonjeno sa liste.', 'success');
        return redirect('/offers');
    }


    public function sendoffer_archived(Request $request, $id)
    {
        $offers = $this->offerFor($id, 'offerer');
        $offers->sendoffer_archived = 1;
        $offers->save();
        toast('Uklonjeno sa liste.', 'success');
        return redirect('/sendOffers');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $offer = $this->offerFor($id, 'any');

        if ($offer->offer_archived == 1 && $offer->sendoffer_archived == 1) {
            // Brisanje proizvoda
            $this->deleteProductWithImages($offer->product);
            $this->deleteProductWithImages($offer->sendproduct);
        }

        $offer->delete();
        toast('Zahtev je obrisan!', 'warning');
        return back();
    }

    private function deleteProductWithImages($product)
    {
        if ($product) {
            // Brisanje slika povezanih sa proizvodom
            $productImages = $product->images;

            if ($productImages) {
                $imagePaths = explode(",", $productImages);
                foreach ($imagePaths as $image) {
                    Storage::delete('public/Product_images' . '/' . $image);
                }
            }

            // Brisanje samog proizvoda
            $product->delete();
        }
    }

    /**
     * Ponuda u kojoj trenutni korisnik ima traženu ulogu, inače 403.
     * acceptor = primio ponudu, offerer = poslao ponudu, any = bilo koja strana.
     */
    private function offerFor($id, string $role): Offer
    {
        $offer = Offer::with(['product', 'sendproduct'])->findOrFail($id);
        $me = (int) auth()->id();
        $isAcceptor = (int) $offer->acceptor === $me;
        $isOfferer = (int) $offer->user_id === $me;

        $allowed = $role === 'acceptor' ? $isAcceptor : ($role === 'offerer' ? $isOfferer : ($isAcceptor || $isOfferer));
        if (!$allowed) {
            abort(403);
        }

        Notify::readForOffer(auth()->user(), $offer->id);

        return $offer;
    }
}

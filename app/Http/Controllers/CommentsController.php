<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\CommentUser;
use App\Models\Offer;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class CommentsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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
    public function store(Request $request, $id)
    {
      
        $request->validate([
            'body' => 'required|string|max:2000',
            'product_user_id' => 'required|exists:users,id',
        ], [
            'body.required' => 'Napiši komentar.',
        ]);

        // Komentar može da ostavi samo učesnik razmene, i to o drugoj strani
        $offer = Offer::findOrFail($id);
        $me = (int) auth()->id();
        $other = (int) $offer->user_id === $me ? (int) $offer->acceptor : ((int) $offer->acceptor === $me ? (int) $offer->user_id : 0);
        if ($other === 0 || (int) $request->input('product_user_id') !== $other) {
            abort(403);
        }

        $comments = new Comment;
        // Oglas ocenjenog korisnika iz ove razmene (kolona je obavezna u bazi)
        $comments->product_id = $other === (int) $offer->acceptor ? (int) $offer->product_id : (int) $offer->sendproduct_id;
        $comments->user_id = auth()->user()->id;
        $comments->product_user_id = $request->input('product_user_id');
        $comments->body = $request->input('body');
        $comments->save();

        CommentUser::create([
            'comment_id' => $comments->id,
            'user_id' =>  $comments->product_user_id
        ]);

        \App\Support\Notify::send(User::find($other), new \App\Notifications\NewCommentNotification($offer, auth()->user(), $comments));

        toast('Hvala! Komentar je objavljen.', 'success');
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class AdminController extends Controller
{
    //

    public function books(){
        $books = Book::all();    
        return response()->json($books);
    }

    public function addBook(Request $request){

        // dd($request->all());

        $request->validate([
            'title' => 'required',  
            'description' => 'required'
        ]);

        try{
        $book = Book::create([
            'title' => $request->title,
            'description' => $request->description
        ]);

          return response()->json([
            'success' => true,
            'message' => 'Book added successfully',
            'book' => $book
        ], 201);
        }
        catch(\Exception $e){
            return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
        }


    }

    

    }

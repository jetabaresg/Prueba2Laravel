<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Book;

class Test
{
    public function handle(Request $request, Closure $next): Response
    {
        $max_price = Book::orderByDesc('price')->first();
        // dd($max_price); 
        if($max_price->price>100){
            return $next($request);
        }else{
            return abort();
        }
    }
}

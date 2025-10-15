<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bus;

class SearchController extends Controller
{
    public function home(){
        // show map + list of buses
        return view('home');
    }

    public function search(Request $r){
        // Basic: find buses by number or name
        $q = $r->q;
        $buses = Bus::where('name','like',"%$q%")
                    ->orWhere('number','like',"%$q%")
                    ->get();
        return view('search.results', compact('buses'));
    }

    public function busesApi(){
        return Bus::select(['id','name','number','current_lat','current_lng'])->whereNotNull('current_lat')->get();
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bus;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class BusController extends Controller
{
    use AuthorizesRequests;
    public function index(){
        $buses = Bus::where('user_id', Auth::id())->get();
        return view('buses.index', compact('buses'));
    }

    public function create(){ return view('buses.create'); }

    public function store(Request $r){
        $r->validate(['name'=>'required','number'=>'required|unique:buses']);
        Bus::create(array_merge($r->only(['name','number','type','contact']), ['user_id'=>Auth::id()]));
        return redirect()->route('buses.index');
    }

    public function show(Bus $bus){
        $this->authorize('view', $bus);
        return view('buses.show', compact('bus'));
    }

    public function edit(Bus $bus){ $this->authorize('update', $bus); return view('buses.edit', compact('bus')); }

    public function update(Request $r, Bus $bus){
        $this->authorize('update', $bus);
        $bus->update($r->only(['name','type','contact']));
        return redirect()->route('buses.index');
    }

    public function destroy(Bus $bus){
        $this->authorize('delete', $bus);
        $bus->delete();
        return redirect()->route('buses.index');
    }

    // Driver posts current lat/lng via AJAX/form
    public function postLocation(Request $r, Bus $bus){
        $this->authorize('update', $bus);
        $r->validate(['current_lat'=>'required','current_lng'=>'required']);
        $bus->update(['current_lat'=>$r->current_lat, 'current_lng'=>$r->current_lng]);
        return response()->json(['status'=>'ok']);
    }
}
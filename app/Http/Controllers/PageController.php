<?php

namespace App\Http\Controllers;



use App\Models\Bus;
use App\Models\Home;
use App\Models\Discover;
use App\Models\Journey;
use App\Models\Reyting;
use App\Models\Showcase;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function main()
    {
        $buses = Bus::all();
        $homes = Home::all();
        $reytings = Reyting::all();
        $journeys = Journey::all();
        $showcases = Showcase::all();
        $discovers = Discover::all();
        return view('main', compact('homes', 'buses', 'journeys', 'showcases', 'reytings', 'discovers'));
    }
    public function admin()
    {
        $buses = Bus::all();
        $homes = Home::all();
        $reytings = Reyting::all();
        $journeys = Journey::all();
        $showcases = Showcase::all();
        $discovers = Discover::all();
        return view('admin', compact('homes', 'buses', 'journeys', 'showcases', 'reytings', 'discovers'));
    }
    public function login()
    {
        return view('login');
    }
    public function homeUpdate(Request $request, $id)
    {
        $item = Home::findOrFail($id);

        $item->title = $request->title;
        $item->description = $request->description;

        // rasm yangilash
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('img'), $filename);
            $item->photo = $filename;
        }

        $item->save();

        return back();
    }
    public function busUpdate(Request $r, $id)
    {
        $item = Bus::findOrFail($id);
        $item->update($r->all());
        return back();
    }

    // JOURNEY
    public function journeyUpdate(Request $r, $id)
    {
        $item = Journey::findOrFail($id);
        $item->update($r->all());
        return back();
    }

    // SHOWCASE
    public function showcaseUpdate(Request $r, $id)
    {
        $item = Showcase::findOrFail($id);
        $item->update($r->all());
        return back();
    }

    // REYTING
    public function reytingUpdate(Request $r, $id)
    {
        $item = Reyting::findOrFail($id);
        $item->update($r->all());
        return back();
    }

    // DISCOVER
    public function discoverUpdate(Request $r, $id)
    {
        $item = Discover::findOrFail($id);
        $item->update($r->all());
        return back();
    }
}

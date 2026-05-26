<?php

namespace App\Http\Controllers;
use App\Models\Experience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExperienceController extends Controller
{   

    public function create(){

        return view('profil_users.add_experience');
    }


    public function store(Request $request){

        $user = Auth::user();
        $request->validate([

            'poste'=>'required',
            'entreprise'=>'required',
            'description'=>'required',
            'date_deb'=>'required',
            'date_fin'=>'required'
        ]);
        $experience = new Experience();
        $experience->poste = $request->poste;
        $experience->entreprise = $request->entreprise;
        $experience->description = $request->description;
        if(max($request->date_deb, $request->date_fin) == $request->date_fin){

        $experience->date_deb = $request->date_deb;

        $experience->date_fin = $request->date_fin;
        $experience->user_id = $user->id;
        $experience->save();
        return redirect()->route('dashboard');}
        else{
            return back()->with('section', 'les date de debut et de fin dsont incoherentes');
        }
    }
    public function show(Request $request){
        $id = $request->route('experience');
        $experience = Experience::find($id);
        //dd($experience->poste);

       return view('profil_users.show_experience', ['experience' => $experience]);

    }
    public function edit($experience){
        $id = $experience;
        $experience = Experience::find($id);    
        
            return view('profil_users.edit_experience', ['experience' => $experience]);
    }
    public function update(Request $request){
        $experience = Experience::find($request->route('id'));
        //dd($experience->poste);
        $request->validate([
            'poste'=>'required',
            'entreprise'=>'required',
            'description'=>'required',
            'date_deb'=>'required',
            'date_fin'=>'required'
        ]);
        $experience->poste = $request->poste;
        $experience->entreprise = $request->entreprise;
        $experience->description = $request->description;
        $experience->date_deb = $request->date_deb;
        $experience->date_fin = $request->date_fin;
        $experience->save();
        return redirect()->route('dashboard');

    }

    public function destroy($experience){
        Experience::destroy($experience);
        return redirect()->route('dashboard');
    }
}

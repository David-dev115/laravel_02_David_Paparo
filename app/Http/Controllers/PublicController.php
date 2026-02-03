<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function homepage () {

    $title = 'Halo blog';
    return view('welcome' , ['titolo' => $title]);
}


public function chiSiamo () {

$arrayPeronaggi = [
    ['id' => 1 , 'name' => 'Master Chief', 'ruolo' => 'Spartan' , 'img' => 'media\chiSiamo\01halo.jpg'  ],
    [ 'id' => 2 , 'name' => 'Cortana', 'ruolo' => 'I.A.' , 'img' => 'media\chiSiamo\02cortana.jpg' ],
    ['id' => 3 , 'name' => 'Capitano Keyes', 'ruolo' => 'Ufficiale' , 'img' => 'media\chiSiamo\03CapitanoKeyes.jpg' ],
    ['id' => 4 , 'name' => 'Sergente Johnson' , 'ruolo' => 'Sotto-ufficiale' , 'img' => 'media\chiSiamo\04SergenteJohnson.jpg'],

];

    return view('chiSiamo', ['personaggi'=> $arrayPeronaggi]);
}

public function dettaglio ($id) {

    $arrayPeronaggi = [
    ['id' => 1 , 'name' => 'Master Chief', 'ruolo' => 'Spartan' , 'img' => 'media\chiSiamo\01halo.jpg'  ],
    [ 'id' => 2 , 'name' => 'Cortana', 'ruolo' => 'I.A.' , 'img' => 'media\chiSiamo\02cortana.jpg' ],
    ['id' => 3 , 'name' => 'Capitano Keyes', 'ruolo' => 'Ufficiale' , 'img' => 'media\chiSiamo\03CapitanoKeyes.jpg' ],
    ['id' => 4 , 'name' => 'Sergente Johnson' , 'ruolo' => 'Sotto-ufficiale' , 'img' => 'media\chiSiamo\04SergenteJohnson.jpg'],

];

foreach($arrayPeronaggi as $personaggiox){

    if($id == $personaggiox['id']){
        
         return view('chi_siamo/detail' , ['personaggio' => $personaggiox ]);

    }

}

   
}



}

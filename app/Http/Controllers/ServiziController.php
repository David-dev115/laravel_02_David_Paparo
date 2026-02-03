<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServiziController extends Controller


{

        public function servizi () {

        $servizi = [

            ['tipo' => 'Guide e Tutorial', 'category' => 'Campagna, multiplayer, modalità Forge', 'img' => 'media/servizi/01-tutorial.png'],
            ['tipo' => 'Trucchi e consigli', 'category' => "Migliora l'esperienza di gioco", 'img' => 'media/servizi/02-trucchi.png'],
            ['tipo' => 'Contenuti Multimediali', 'category' => "Video GamePlay, clip, interviste", 'img' => 'media/servizi/03-multimedia.png'],

        ];

        return view('servizi' , ['service' => $servizi]);

}

    
    public function dettaglio ($segnaposto) {

            $servizi = [

            ['tipo' => 'Guide e Tutorial', 'category' => 'Campagna, multiplayer, modalità Forge', 'img' => 'media/servizi/01-tutorial.png'],
            ['tipo' => 'Trucchi e consigli', 'category' => "Migliora l'esperienza di gioco", 'img' => 'media/servizi/02-trucchi.png'],
            ['tipo' => 'Contenuti Multimediali', 'category' => "Video GamePlay, clip, interviste", 'img' => 'media/servizi/03-multimedia.png'],

        ];

        foreach( $servizi as $servizio ){

            if ($segnaposto == $servizio['tipo']){
                
                return view('servizi/dettaglioServizio' , ['serviziox' => $servizio]);

            }

        }

    
        

    }
}

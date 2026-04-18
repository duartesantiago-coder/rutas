<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Nombre extends Controller
{
    public function index()
    {
        $titulo = "Kirkianos";
        $int = "Duarte Santiago, Semeguen Valentino y Villarreal Bruno";
        return view('nombre', compact('titulo', 'int'));
    }
    public function pax()
    {
        $tema = "Tema: Pax Historia";
        $cont = "Pax Historia es un innovador juego de estrategia sandbox (mundo abierto) basado en navegador, potenciado por Inteligencia Artificial, que permite a los jugadores explorar escenarios históricos alternativos desde la antigüedad hasta la actualidad.";
        return view('pax', compact('tema', 'cont'));
    
    }
    public function historia()
    {
        $tema = "Tema: Historia";
        $cont = "Una partida de Pax Historia es dinámica y llena de giros inesperados: los jugadores comienzan formando alianzas estratégicas que suelen romperse con traiciones cuando surge una mejor oportunidad, mientras se desarrollan conflictos, jugadas inteligentes y uso de cartas que pueden cambiar completamente el rumbo del juego; lo interesante es que no siempre gana el más fuerte militarmente, sino quien mejor maneje la diplomacia, el comercio o los eventos, lo que hace que el final sea impredecible y cada partida se sienta como una historia única.";
        return view('historia', compact('tema', 'cont'));
    }
}
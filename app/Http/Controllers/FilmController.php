<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;
//use Illuminate\Http\Client\Request;
use Illuminate\Http\Request;

class FilmController extends Controller
{

    /**
     * Read films from storage
     */
    public static function readFilms(): array {
        $films = Storage::json('/public/films.json');
        return $films;
    }
    /**
     * List films older than input year 
     * if year is not infomed 2000 year will be used as criteria
     */
    public function listOldFilms($year = null)
    {        
        $old_films = [];
        if (is_null($year))
        $year = 2000;
    
        $title = "Listado de Pelis Antiguas (Antes de $year)";    
        $films = FilmController::readFilms();

        foreach ($films as $film) {
        //foreach ($this->datasource as $film) {
            if ($film['year'] < $year)
                $old_films[] = $film;
        }
        return view('films.list', ["films" => $old_films, "title" => $title]);
    }
    /**
     * List films younger than input year
     * if year is not infomed 2000 year will be used as criteria
     */
    public function listNewFilms($year = null)
    {
        $new_films = [];
        if (is_null($year))
            $year = 2000;

        $title = "Listado de Pelis Nuevas (Después de $year)";
        $films = FilmController::readFilms();

        foreach ($films as $film) {
            if ($film['year'] >= $year)
                $new_films[] = $film;
        }
        return view('films.list', ["films" => $new_films, "title" => $title]);
    }
    /**
     * Lista TODAS las películas o filtra x año o categoría.
     */
    public function listFilms($year = null, $genre = null)
    {
        $films_filtered = [];

        $title = "Listado de todas las pelis";
        $films = FilmController::readFilms();

        //if year and genre are null
        if (is_null($year) && is_null($genre))
            return view('films.list', ["films" => $films, "title" => $title]);

        //list based on year or genre informed
        foreach ($films as $film) {
            if ((!is_null($year) && is_null($genre)) && $film['year'] == $year){
                $title = "Listado de todas las pelis filtrado x año";
                $films_filtered[] = $film;
            }else if((is_null($year) && !is_null($genre)) && strtolower($film['genre']) == strtolower($genre)){
                $title = "Listado de todas las pelis filtrado x categoria";
                $films_filtered[] = $film;
            }else if(!is_null($year) && !is_null($genre) && strtolower($film['genre']) == strtolower($genre) && $film['year'] == $year){
                $title = "Listado de todas las pelis filtrado x categoria y año";
                $films_filtered[] = $film;
            }
        }
        return view("films.list", ["films" => $films_filtered, "title" => $title]);
    }

    public function listFilmsByYear($year = null)
    {
        $films_filtered = [];

        $title = "Listado de todas las pelis";
        $films = FilmController::readFilms();

        //if year are null
        if (is_null($year))
            return view('films.list', ["films" => $films, "title" => $title]);

        //list based on year informed
        foreach ($films as $film) {
            if ((!is_null($year)) && $film['year'] == $year){
                $title = "Listado de todas las pelis filtrado x año";
                $films_filtered[] = $film;
            }
        }
        return view("films.list", ["films" => $films_filtered, "title" => $title]);
    }

    public function listFilmsByGenre($genre = null)
    {
        $films_filtered = [];

        $title = "Listado de todas las pelis";
        $films = FilmController::readFilms();

        //if genre is null
        if (is_null($genre))
            return view('films.list', ["films" => $films, "title" => $title]);

        //list based on genre informed
        foreach ($films as $film) {
            if((!is_null($genre)) && strtolower($film['genre']) == strtolower($genre)){
                $title = "Listado de todas las pelis filtrado x categoria";
                $films_filtered[] = $film;
            }
            
        }
        return view("films.list", ["films" => $films_filtered, "title" => $title]);
    }

    public function sortFilmsByYearDesc() {
        $films_sorted = [];

        $title = "Listado de las pelis ordenadas por año (descendente)";
        $films = FilmController::readFilms();

        usort($films, 
            function ($a, $b) {
                return $b['year'] <=> $a['year'];   
            }
        );

        foreach ($films as $film) {
            $films_sorted[] = $film;
        }

        return view("films.list", ["films" => $films_sorted, "title" => $title]);
    }

    public function numOfFilms() {

        $title = "Número de películas registradas";
        $films = FilmController::readFilms();

        $counter = 0;

        foreach ($films as $film) {
            $counter++;
        }



        return view("films.count", ["films" => $counter, "title" => $title]);
    }

    public function isFilm($filmName): bool {
        $films = FilmController::readFilms();

        foreach($films as $film) {
            if (strtolower($film['name']) == strtolower($filmName)) {
                return true;
            }
        }

        return false;
    }

    public function createFilm(Request $request) {
        $name = trim($request->input('name'));

        if ($this->isFilm($name)) {
            return redirect('/')->with('error',"La película \"$name\" ya existe.")->withInput();
        }

        $films = FilmController::readFilms();

        $films[] = [
            'name' => $name,
            'year' => (int) $request->input('year'),
            'genre' => $request->input('genre'),
            'img_url' => $request->input('img_url'),
            'country' => $request->input('country'),
            'duration' => $request->input('duration'),
        ];

        Storage::put('/public/films.json', json_encode($films, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        return $this->listFilms();

    }
}

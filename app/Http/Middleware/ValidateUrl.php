<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateUrl
{
    /**
     * Handle an incoming request.
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next): Response
    {
        $url = $request->input('img_url');

        if(!filter_var($url, FILTER_VALIDATE_URL) || !preg_match('/\.(jpg|jpeg|png)(\?.*)?$/i', $url)) {
            return redirect('/')->with('error','La URL de la imagen o la extensión no es correcta. Prueba con una imagen diferente.')->withInput();            
        }

        return $next($request);
    }
}

<!doctype html>
<html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('titre') · Fréquences Plus</title>
<style>
*{box-sizing:border-box}body{max-width:54rem;margin:2rem auto;padding:0 1rem;font:1rem/1.6 system-ui;color:#162c3c;background:#f5f8fa}header,main{background:white;border:1px solid #d5dfe6;padding:1.2rem;margin-bottom:1rem}header{display:flex;align-items:center;justify-content:space-between}a{color:#14557d}label{display:block;margin-top:.7rem}button,input,select{font:inherit;padding:.35rem .6rem;max-width:100%}button{cursor:pointer}table{width:100%;border-collapse:collapse}th,td{text-align:left;padding:.45rem;border-bottom:1px solid #ccd7df}.erreur{color:#8e2020}h1{line-height:1.2}
</style></head><body><header><strong>Fréquences Plus</strong>@auth<form method="post" action="{{ route('logout') }}">@csrf<button>Déconnexion</button></form>@endauth</header>
<main><h1>@yield('titre')</h1>
@if(session('message'))<p role="status">{{ session('message') }}</p>@endif
@if($errors->any())<ul class="erreur" role="alert">@foreach($errors->all() as $erreur)<li>{{ $erreur }}</li>@endforeach</ul>@endif
@yield('contenu')</main></body></html>

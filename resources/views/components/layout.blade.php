<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" href="images/ofsGreenLogo.png">
    @section('seo')
        {!! seo() !!}
    @show

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>

    <nav>
        <ul>
            <li>
                <a href="{{route('index')}}" class="{{request()->is('/') ? 'active' : ''}}">Home</a>
            </li>
            <li>
                <a href="{{route('cart')}}" class="{{request()->is('cart') ? 'active' : ''}}">Cart <sup>{{Saeedvir\ShoppingCart\Facades\Cart::count()}}</sup></a>

            </li>
            <li>
                <a  href="{{route('product-upload')}}" class="{{request()->is('product-upload') ? 'active' : ''}}">Upload Product</a>
            </li>
        </ul>
    </nav>
<main>
    {{$slot}}
</main>
</body>
</html>

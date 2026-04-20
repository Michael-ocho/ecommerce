<x-layout>
    @section('seo')
        {!! seo()->for($product) !!}
    @endsection
     <p>{{$product->title}}</p>

    <p>{{ $product->description }}</p>

</x-layout>

<x-layout>
    @push('styles')
        @vite('resources/css/main.css')
    @endpush



<div class="body_container">

    <div class="side_bar">
        <h2 align='center'><span style="border-bottom: 1px solid black;">Category</span></h2>
        <div>
            <a href="">Nuts</a>
        </div>
    </div>

    <div class="products">
        @foreach ($products as $product)
            <a href="{{route('show', $product->id)}}" style="text-decoration: none;color:black;">

                <div class="product_container">
                    <form action="{{route('addToCart')}}" method="POST">
                        @csrf

                        <b>{{$product->title}}</b> <br>
                        <img src="{{asset($product->image)}}" alt="" width="70px" height="50px"><br>

                        <p style="font-size: 10px">{{Illuminate\Support\Str::words($product->description, 3)}}</p>
                        <div>
                            <b>${{$product->price}}</b> Per
                            @if ($product->stock === 0)
                                <span>&frac12;</span>
                            @endif
                            kg
                        </div>
            </a>

                        <input type="text" value="1" name="quantity_{{$product->id}}" style="width: 50px" onclick="event.stopPropagation()"><br><br>
                            @error('quantity_'.$product->id)
                                {{$message}}
                            @enderror


                        <input type="hidden" value="{{$product->id}}" name="id">
                        <input type="hidden" value="{{$product->name}}" name="name">
                        <input type="hidden" value="{{$product->price}}" name="price">

                        {{-- @if( session('error_id')=== $product->id)
                            <span>{{ session('error') }}</span>
                        @endif --}}

                        @if ($product->stock === 0)
                            <p style="font-size: 10px; color:red; margin-top:-10px">Item currently not available for import from home country.</p>
                        @else
                            <x-button> Add to Cart </x-button> <br>

                        @endif

                        @if (session('success_id') === $product->id)
                            <span style="background-color: rgb(115, 228, 115); padding: 3px; border-radius:3px; font-size: 10px;">{{session('success')}}</span>
                        @endif


                    </form>
                </div>

    @endforeach


    </div>
    {{-- {{$products->links()}} --}}

</div>



</x-layout>

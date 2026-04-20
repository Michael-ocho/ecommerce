<x-layout>

    @if ($cart_items->isEmpty())
        <p align='center'>There is nothing in your cart!</p>
        <p align='center'><a href="{{route('index')}}" >Continue Shopping</a></p>
    @else
        {{$cart_items}}
        <table border="1">
            <tr>
                <th>Product Name</th>
                <th>Quantity</th>
                <th>Price per Qty</th>
                <th>Subtotal</th>

                <th>Action</th>
            </tr>
            @foreach ($cart_items as $item)
            <tr>
                <td>{{$item->attributes['name']}}</td>
                <td>{{$item->quantity}}</td>
                <td>{{$item->attributes['price']}}</td>
                <td>{{$item->attributes['price'] * $item->quantity}}</td>
            </tr>
            @endforeach

        </table>

        <form action="{{route('clear')}}" method="POST">
        @method('delete')
        @csrf
        <x-button>Clear cart</x-button>
    </form>
    @endif



</x-layout>

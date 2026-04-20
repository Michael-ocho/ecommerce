<x-layout>
    @push('styles')
    @vite('resources/css/upload.css')
    @endpush


    <form action="{{route('upload')}}" method="POST" enctype="multipart/form-data" align='center'>
        @csrf

        Title: <input type="text" name="title" value="{{old('title')}}"><br><br>

            @error('title')
                {{$message}}
            @enderror

        Price: <input type="text" name="price" value="{{old('price')}}"><br><br>
            @error('price')
                {{$message}}
            @enderror

        Description: <input type="text" name="description" value="{{old('description')}}"><br><br>
            @error('description')
                {{$message}}
            @enderror

        Image: <input type="file" name="image" accept="jpg, png, jpeg"><br><br>
            @error('image')
                {{$message}}
            @enderror

        <x-button onclick="return confirm('Are you Sure?')"> Upload Product</x-button>
    </form>
</x-layout>

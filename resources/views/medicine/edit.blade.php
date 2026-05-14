<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Medicine Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if($errors->any())
                        @foreach($errors->all() as $error)
                            <p style="color:red;">{{$error}}</p>
                        @endforeach
                    @endif
                </div>
                <div class="p-6 text-gray-900">
                    <div class="align">
                         <form action="{{route('medicine.update', ['medicine' => $medicine])}}" method="POST">
                            @csrf
                            @method('put')

                            <Label>Medicine Name:</Label><br>
                            <input type="text" name="medicine_name" value="{{$medicine->medicine_name}}"><br>

                            <Label>Generic Name:</Label><br>
                            <input type="text" name="generic_name" value="{{$medicine->generic_name}}"><br>

                            <Label>Category:</Label><br>
                            <select name="category">
                                <option value="Tablet" @selected($medicine->category == 'Tablet')>Tablet</option>
                                <option value="Syrup" @selected($medicine->category == 'Syrup')>Syrup</option>
                            </select><br>

                            <Label>Quantity:</Label><br>
                            <input type="number" name="qty" value="{{$medicine->qty}}"><br>

                            <Label>Expiration Date:</Label><br>
                            <input type="date" name="expire_date" value="{{$medicine->expire_date}}"><br>

                            <Label>Price:</Label><br>
                            <input type="number" name="price" value="{{$medicine->price}}"><br>

                            <Label>Status:</Label><br>
                            <select name="status">
                                <option value="InStock" @selected($medicine->status == 'InStock')>In Stock</option>
                                <option value="NoStock" @selected($medicine->status == 'NoStock')>No Stock</option>
                            </select><br><br>

                            <button type="submit">Update</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <style>
    button{
        background-color: blue; 
        color: white;
        width: 100px;
        height: 40px;
        border-radius: 12px; 
    }

    .align{
        justify-content: center;
        align-items: center;    
        display:flex;
        flex-position: column;
    }

    input{
        width: 400px;
    }

    select{
        width: 400px;
    }

</style>
</x-app-layout>


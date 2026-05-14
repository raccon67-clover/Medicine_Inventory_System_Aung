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
                         <form action="{{route('medicine.store')}}" method="POST">
                            @csrf
                            @method('post')

                            <Label>Medicine Name:</Label><br>
                            <input type="text" name="medicine_name" placeholder=""><br>

                            <Label>Generic Name:</Label><br>
                            <input type="text" name="generic_name" placeholder=""><br>

                            <Label>Category:</Label><br>
                            <select name="category">
                                <option value="">-- Select --</option>
                                <option value="Tablet">Tablet</option>
                                <option value="Syrup">Syrup</option>
                            </select><br>

                            <Label>Quantity:</Label><br>
                            <input type="number" name="qty" placeholder=""><br>

                            <Label>Expiration Date:</Label><br>
                            <input type="date" name="expire_date" style="heigth: 6000px;"><br>

                            <Label>Price:</Label><br>
                            <input type="number" name="price" placeholder=""><br>

                            <Label>Status:</Label><br>
                            <select name="status">
                                <option value="">-- Select --</option>
                                <option value="InStock">In Stock</option>
                                <option value="NoStock">No Stock</option>
                            </select><br><br>

                            <button type="submit">Add</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <style>
    button{
        background-color: green; 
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


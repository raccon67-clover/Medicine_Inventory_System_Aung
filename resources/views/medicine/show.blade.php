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
                    
                        <div class="align">

                        <table style="display:center;">
                        <thead>
                            <tr>
                                <th class="px-6">ID</th>
                                <th class="px-6">Medicine Name</th>
                                <th class="px-6">Category</th>
                                <th class="px-6">Quantity</th>
                                <th class="px-6">Expiry Date</th>
                                <th class="px-6">Price</th>
                                <th class="px-6">Status</th>
                                
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="px-6">{{$medicine->id}}</td>
                                <td class="px-6">{{$medicine->medicine_name}}</td>
                                <td class="px-6">{{$medicine->category}}</td>
                                <td class="px-6">$ {{$medicine->qty}}</td>    
                                <td class="px-6">{{$medicine->expire_date}}</td>
                                <td class="px-6">{{$medicine->price}}</td>
                                <td class="px-6">{{$medicine->status}}</td>
                             </td>
                            </tr>
                        </tbody>
                    </table><br><br>
                        <form action="{{route('medicine.index')}}" method="get">
                            <button type="submit">Return</button>
                        </form>
                    </div>
               
                </div>
            </div>
        </div>
    </div>

     <style>
    button{
        background-color: red; 
        color: white;
        width: 100px;
        height: 40px;
        border-radius: 12px; 
    }

    .align{
        justify-content: center;
        align-items: center;    
        display:grid;
        
    }

    input{
        width: 400px;
    }

    select{
        width: 400px;
    }

</style>
</x-app-layout>


 
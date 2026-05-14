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
                    @if(session('success'))
                        <p style="color: green;">{{ session('success') }}</p>
                    @endif

                    <a href="{{ route('medicine.create') }}" class="add-btn">Add Medicine</a>
                    <a href="{{ route('medicine.pdf') }}" class="pdf-btn">Export PDF</a>


                    <div class="align">
                        <table>
                            <thead>
                                <tr>
                                    <th class="px-6">ID</th>
                                    <th class="px-6">Medicine Name</th>
                                    <th class="px-6">Category</th>
                                    <th class="px-6">Price</th>
                                    <th class="px-6">Status</th>
                                    <th class="px-6">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($medicines as $medicine)
                                    <tr>
                                        <td class="px-6">{{ $medicine->id }}</td>
                                        <td class="px-6">{{ $medicine->medicine_name }}</td>
                                        <td class="px-6">{{ $medicine->category }}</td>
                                        <td class="px-6">$ {{ $medicine->price }}</td>
                                        <td class="px-6">{{ $medicine->status }}</td>

                                        <td class="px-6">
                                            <div class="action-buttons">
                                                <a href="{{ route('medicine.edit', ['medicine' => $medicine]) }}" class="btn edit-btn">
                                                    Edit
                                                </a>

                                                <a href="{{ route('medicine.show', ['medicine' => $medicine]) }}" class="btn view-btn">
                                                    View
                                                </a>

                                                <form action="{{ route('medicine.destroy', ['medicine' => $medicine]) }}" method="post">
                                                    @csrf
                                                    @method('delete')
                                                    <button type="submit" class="btn delete-btn">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <style>
        .align {
            display: flex;
            justify-content: center;
            margin-top: 30px;
        }

        table {
            border-collapse: collapse;
        }

        th,
        td {
            padding: 10px 24px;
            text-align: left;
        }


        .action-buttons {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .action-buttons form {
            margin: 0;
        }

        .btn {
            display: inline-block;
            width: 80px;
            padding: 8px 0;
            color: white;
            text-align: center;
            text-decoration: none;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .edit-btn {
            background-color: blue;
        }

        .view-btn {
            background-color: green;
        }

        .delete-btn {
            background-color: red;
        }

        .add-btn,
        .pdf-btn {
            display: inline-block;
            color: white;
            padding: 8px 14px;
            text-decoration: none;
            border-radius: 6px;
        }

        .add-btn {
            background-color: green;
        }

        .pdf-btn {
            background-color: red;
        }

    </style>
</x-app-layout>

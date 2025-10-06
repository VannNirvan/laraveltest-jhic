<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fantastic Store</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Custom styles for subtle hover effect */
        .product-card {
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        /* Custom styling for pagination links */
        .pagination-container {
            margin-top: 3rem;
            display: flex;
            flex-direction: column; /* Stack elements vertically */
            align-items: center; /* Center horizontally */
            gap: 1rem; /* Space between elements */
        }

        /* Target the "Showing X to Y of Z results" text */
        .pagination-container .text-sm.text-gray-700.leading-5 {
            order: -1; /* Place it above other elements */
            margin-bottom: 0.5rem; /* Add some space below */
            text-align: center; /* Center the text */
        }

        /* Ensure pagination links are also centered */
        .pagination-container nav {
            width: 100%; /* Take full width */
            display: flex;
            flex-direction: column; /* Stack nav elements vertically on small screens */
            align-items: center;
        }

        @media (min-width: 640px) { /* sm breakpoint */
            .pagination-container {
                flex-direction: row; /* Align horizontally on larger screens */
                justify-content: space-between; /* Space out elements */
                align-items: center;
            }
            .pagination-container .text-sm.text-gray-700.leading-5 {
                order: 0; /* Reset order */
                margin-bottom: 0;
                text-align: left; /* Align text to left */
            }
            .pagination-container nav {
                flex-direction: row; /* Align nav elements horizontally */
                justify-content: flex-end; /* Push page numbers to right */
            }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 font-sans antialiased text-gray-800">
    <div class="container mx-auto p-6 lg:p-10">
        <header class="text-center mb-12 py-8 bg-white rounded-xl shadow-lg">
            <h1 class="text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-purple-600 mb-4">
                Fantastic Store
            </h1>
            <p class="text-lg text-gray-600">Temukan produk elektronik impian Anda!</p>
        </header>

        <div class="mb-10">
            <form action="{{ route('fantasticstore') }}" method="GET" class="flex justify-center max-w-2xl mx-auto">
                <input type="text" name="search" placeholder="Cari nama produk atau deskripsi..." value="{{ request('search') }}"
                       class="w-full p-4 border border-gray-300 rounded-l-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-lg">
                <button type="submit"
                        class="bg-blue-600 text-white px-6 py-4 rounded-r-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-150 ease-in-out text-lg font-semibold">
                    Cari
                </button>
            </form>
        </div>

        @if($produks->isEmpty())
            <p class="text-center text-gray-600 text-xl py-10 bg-white rounded-lg shadow-md">Tidak ada produk ditemukan.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                @foreach($produks as $produk)
                    <div class="product-card bg-white rounded-xl shadow-lg overflow-hidden flex flex-col">
                        <div class="p-6 flex-grow">
                            <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ $produk->nama_produk }}</h2>
                            <div class="flex items-center mb-3">
                                <span class="text-yellow-500 text-xl font-bold mr-2">{{ $produk->rating ?? 'N/A' }}</span>
                                @if($produk->rating)
                                    <div class="flex">
                                        @for ($i = 0; $i < floor($produk->rating); $i++)
                                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.538 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.783.57-1.838-.197-1.538-1.118l1.07-3.292a1 1 0 00-.364-1.118l-2.8-2.034c-.783-.57-.381-1.81.588-1.81h3.462a1 1 0 00.95-.69l1.07-3.292z"></path></svg>
                                        @endfor
                                        @if ($produk->rating - floor($produk->rating) >= 0.5)
                                            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.538 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.783.57-1.838-.197-1.538-1.118l1.07-3.292a1 1 0 00-.364-1.118l-2.8-2.034c-.783-.57-.381-1.81.588-1.81h3.462a1 1 0 00.95-.69l1.07-3.292z"></path></svg>
                                        @endif
                                    </div>
                                @endif
                            </div>
                            <p class="text-gray-600 text-sm mb-4 flex-grow">{{ Str::limit($produk->deskripsi, 120) ?? 'Tidak ada deskripsi.' }}</p>
                        </div>
                        <div class="bg-gray-50 p-6 border-t border-gray-100">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-3xl font-extrabold text-blue-700">Rp{{ number_format($produk->harga, 0, ',', '.') }}</span>
                                <span class="text-sm text-gray-600">Terjual: <span class="font-semibold">{{ $produk->jumlah_yang_terjual }}</span></span>
                            </div>
                            <p class="text-sm text-gray-600">Stok Tersisa: <span class="font-semibold">{{ $produk->sisa_stok }}</span></p>
                            <button class="mt-4 w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-150 ease-in-out font-semibold">
                                Beli Sekarang
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-12 pagination-container">
                {{ $produks->links('pagination::tailwind') }}
            </div>
        @endif
    </div>
</body>
</html>
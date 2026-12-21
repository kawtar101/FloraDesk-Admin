<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="FloraDesk - Plant nursery inventory management">

    <title>FloraDesk - Inventory Management</title>

    <link rel="stylesheet" href="./css/output.css">
</head>

<body class="min-h-screen bg-[#F6F8F3] text-[#263B2D]">

    <!-- HEADER -->
    <header class="bg-white border-b border-[#E5EAE2]">
        <div class="max-w-7xl mx-auto px-6 py-5 flex flex-col gap-4 sm:flex-row sm:justify-between sm:items-center">

            <a href="#" class="text-2xl font-bold text-[#315C3B]">
                🌿 FloraDesk
            </a>

            <nav aria-label="Main navigation" class="flex gap-6 text-sm font-medium text-gray-600"> 
                <a href="#dashboard" class="hover:text-[#315C3B] transition">Dashboard</a>
                <a href="#weather" class="hover:text-[#315C3B] transition">Weather</a>
                <a href="#inventory" class="hover:text-[#315C3B] transition">Inventory</a>
            </nav>

        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-10 space-y-10">
<p></p>
        <!-- INTRODUCTION -->
        <section>

            <p class="text-sm uppercase tracking-widest font-semibold text-[#789477]">
                Nursery management
            </p>

            <h1 class="text-3xl sm:text-4xl font-bold mt-2">
                Inventory Dashboard
            </h1>

            <p class="text-gray-500 mt-2">
                Manage your plants, monitor your stock and keep your nursery growing.
            </p>
        </section>

        <!-- DASHBOARD -->
        <section id="dashboard" aria-labelledby="dashboard-title" class="space-y-5">

            <h2 id="dashboard-title" class="text-xl font-semibold">
                Overview
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

                <article class="bg-white border border-[#E5EAE2] rounded-2xl p-6 shadow-sm">
                    <p class="text-sm text-gray-500">Plant References</p>
                    <p id="total-plants" class="text-3xl font-bold text-[#315C3B] mt-3">0</p>
                    <p class="text-xs text-gray-400 mt-2">Different plant varieties</p>
                </article>

                <article class="bg-white border border-[#E5EAE2] rounded-2xl p-6 shadow-sm">
                    <p class="text-sm text-gray-500">Total Quantity</p>
                    <p id="total-quantity" class="text-3xl font-bold text-[#315C3B] mt-3">0</p>
                    <p class="text-xs text-gray-400 mt-2">Plants currently in stock</p>
                </article>

                <article class="bg-white border border-[#E5EAE2] rounded-2xl p-6 shadow-sm">
                    <p class="text-sm text-gray-500">Total Stock Value</p>
                    <p id="total-value" class="text-3xl font-bold text-[#315C3B] mt-3">0 DH</p>
                    <p class="text-xs text-gray-400 mt-2">Estimated inventory value</p>
                </article>

            </div>
        </section>

        <!-- WEATHER -->

        <section id="weather" class="rounded-2xl border border-[#E5EAE2] bg-white p-6 shadow-sm">

            <!-- Section heading -->
            <div class="mb-5">
                <h2 class="text-xl font-bold text-[#263B2D]">
                    Weather & Plant Care
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Check the weather conditions to help care for your plants.
                </p>
            </div>

            <!-- City search form -->
            <form id="weather-form" class="flex flex-col gap-3 sm:flex-row">

                <input type="text" id="city-input" name="city" placeholder="Enter a city..." required
                    class="min-w-0 flex-1 rounded-lg border border-[#DCE4D8] px-4 py-3 text-sm outline-none focus:border-[#6B8F5E] focus:ring-2 focus:ring-[#6B8F5E]/20">

                <button  id= "search-btn" type="button"
                    class="rounded-lg bg-[#557A46] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#426437]">
                    Check Weather
                </button>

            </form>

            <!-- Weather result -->
            <div id="weather-result" class="mt-6 rounded-xl bg-[#F6F8F3] p-5" aria-live="polite">

                <div class="space-y-4">

                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm text-gray-500">Current weather</p>
                            <h3 id = "weather-city"class="text-xl font-bold text-[#263B2D]">Casablanca</h3>
                        </div>

                        <span class="text-3xl">☀️</span>
                    </div>

                    <p id = "temp" class="text-4xl font-bold text-[#263B2D]">24°C</p>

                    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3">

                        <div>
                            <p class="text-xs text-gray-500">Wind</p>
                            <p id = "wind" class="font-semibold">12 km/h</p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Precipitation</p>
                            <p id = "weather-rain" class="font-semibold">0 mm</p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-500">Care tip</p>
                            <p class="text-sm font-semibold">Check soil moisture</p>
                        </div>

                    </div>

                </div>

                <p class="text-sm text-gray-500">
                    Enter a city to see its weather information.
                </p>
            </div>

        </section>

       

        <!-- INVENTORY -->
        <section id="inventory" aria-labelledby="inventory-title" class="space-y-6">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                <div>
                    <p class="text-sm uppercase tracking-widest text-[#789477] font-semibold">
                        Your collection
                    </p>

                    <h2 id="inventory-title" class="text-2xl font-bold mt-1">
                        Plant Inventory
                    </h2>
                </div>

                <button type="button" id="add-plant-btn"
                    class="bg-[#315C3B] text-white font-semibold px-5 py-3 rounded-xl hover:bg-[#24482E] transition shadow-sm">
                    + Add a plant
                </button>

            </div>

            <!-- SEARCH AND FILTERS -->
            <div
                class="bg-white border border-[#E5EAE2] rounded-2xl p-5 shadow-sm grid grid-cols-1 md:grid-cols-3 gap-4">

                <div>
                    <label for="search-input" class="block text-sm font-medium text-gray-600 mb-2">
                        Search plants
                    </label>

                    <input type="search" id="search-input" placeholder="Search by common or scientific name..."
                        class="w-full border border-gray-200 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-[#789477]/30 focus:border-[#789477]">
                </div>

                <div>
                    <label for="category-filter" class="block text-sm font-medium text-gray-600 mb-2">
                        Filter by category
                    </label>

                    <select id="category-filter"
                        class="w-full border border-gray-200 bg-white rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-[#789477]/30">

                        <option value="all">All categories</option>
                        <option value="Aromatique">Aromatique</option>
                        <option value="Plante d'intérieur">Plante d'intérieur</option>
                        <option value="Arbre fruitier">Arbre fruitier</option>
                        <option value="Succulente">Succulente</option>
                        <option value="Plante ornementale">Plante ornementale</option>

                    </select>
                </div>

                <div>
                    <label for="sort-select" class="block text-sm font-medium text-gray-600 mb-2">
                        Sort plants
                    </label>

                    <select id="sort-select"
                        class="w-full border border-gray-200 bg-white rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-[#789477]/30">

                         <option value="">Sort by</option>
                        <option value="name-asc">Name: A to Z</option>
                        <option value="name-desc">Name: Z to A</option>

                        <option value="price-asc">Price: Ascending</option>
                        <option value="price-desc">Price: Descending</option>

                        <option value="quantity-asc">Quantity: Ascending</option>
                        <option value="quantity-desc">Quantity: Descending</option>

                    </select>
                </div>

            </div>

            <p id="inventory-message" role="status" aria-live="polite" class="text-sm text-gray-500"></p>

            <!-- PLANTS WILL BE GENERATED HERE -->
            <div id="plants-container" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

                <!-- <article
                    class="overflow-hidden rounded-2xl border border-[#E5EAE2] bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-md"> -->

                    <!-- Plant image -->
                    <!-- <div class="relative h-48 bg-[#F0F4EC]">
                        <img src="https://images.unsplash.com/photo-1501004318641-b39e6451bec6" alt="Green indoor plant"
                            class="h-full w-full object-cover">

                        Critical stock badge -->
                        <!-- <span
                            class="absolute right-3 top-3 rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">  -->
                            <!-- Critical Stock
                        </span>
                    </div>

                    Plant information
                    <div class="space-y-3 p-5">

                        <div>
                          <h3 class="text-lg font-bold text-[#263B2D]">
                                Monstera
                            </h3>

                            <p class="text-sm italic text-gray-500">
                                Monstera deliciosa
                            </p>
                        </div> --> 
<!-- 
                        <div class="flex flex-wrap gap-2">
                            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-800">
                                Plante d'intérieur
                            </span>

                            <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-medium text-yellow-800">
                                Mi-ombre
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-3 border-t border-[#E5EAE2] pt-3"> -->

                            <!-- <div>
                                <p class="text-xs text-gray-500">Quantity</p>
                                <p class="font-semibold text-[#263B2D]">3 units</p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-500">Unit price</p>
                                <p class="font-semibold text-[#263B2D]">120 DH</p>
                            </div>

                        </div>

                        <div class="flex gap-2 pt-2"> -->
                            <!-- <button type="button"
                                class="flex-1 rounded-lg bg-[#EAF0E6] px-3 py-2 text-sm font-semibold text-[#263B2D] hover:bg-[#DCE7D5]">
                                Edit
                            </button>

                            <button type="button"
                                class="flex-1 rounded-lg bg-red-50 px-3 py-2 text-sm font-semibold text-red-700 hover:bg-red-100">
                                Delete
                            </button>
                        </div> -->

                    <!-- </div>
                    </article> -->


            </div>

        </section>

    </main>
    <footer class="bg-white border-t border-[#E5EAE2] mt-12">
        <div class="max-w-7xl mx-auto px-6 py-6 text-center text-sm text-gray-500">
            © 2026 FloraDesk — Plant Nursery Management

        </div>

    </footer>

    <!-- ADD / EDIT PLANT DIALOG -->
    <dialog id="plant-dialog" aria-labelledby="form-title"
        class="m-auto w-[calc(100%-2rem)] max-w-lg rounded-2xl p-0 shadow-2xl backdrop:bg-black/50">

        <div class="p-6 sm:p-8">

            <h2 id="form-title" class="text-2xl font-bold mb-6">
                Add a plant
            </h2>

            <form id="plant-form" class="space-y-4">

                <div>
                    <label for="plant-name" class="block text-sm font-medium mb-1">Common name</label>
                    <input type="text" id="plant-name" name="name" 
                        class="w-full border border-gray-200 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-[#789477]/30 outline-none">
                        <p id="plant-name-error" class="text-sm text-red-600"></p>
                </div>

                <div>
                    <label for="scientific-name" class="block text-sm font-medium mb-1">Scientific name</label>
                    <input type="text" id="scientific-name" name="scientificName" 
                        class="w-full border border-gray-200 rounded-lg px-3 py-2.5 focus:ring-2 focus:ring-[#789477]/30 outline-none">
                        <p id="scientific-name-error" class="text-sm text-red-600"></p>
                </div>

                <div>
                    <label for="plant-category" class="block text-sm font-medium mb-1">Category</label>
                    <select id="plant-category" name="category" 
                        class="w-full border border-gray-200 rounded-lg px-3 py-2.5 bg-white">
                        <option value="">Choose a category</option>
                        <option value="Aromatique">Aromatique</option>
                        <option value="Plante d'intérieur">Plante d'intérieur</option>
                        <option value="Arbre fruitier">Arbre fruitier</option>
                        <option value="Succulente">Succulente</option>
                        <option value="Plante ornementale">Plante ornementale</option>
                    </select>
                    <p id="plant-category-error" class="text-sm text-red-600"></p>
                </div>

                <div>
                    <label for="plant-exposition" class="block text-sm font-medium mb-1">Exposure</label>
                    <input type="text" id="plant-exposition" name="exposition" 
                        class="w-full border border-gray-200 rounded-lg px-3 py-2.5">
                        <p id="plant-exposition-error" class="text-sm text-red-600"></p>
                </div>

                <div>
                    <label for="plant-watering" class="block text-sm font-medium mb-1">Watering</label>
                    <input type="text" id="plant-watering" name="watering" 
                        class="w-full border border-gray-200 rounded-lg px-3 py-2.5">
                        <p id="plant-watering-error" class="text-sm text-red-600"></p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="plant-quantity" class="block text-sm font-medium mb-1">Quantity</label>
                        <input type="number" id="plant-quantity" name="quantity"  
                            class="w-full border border-gray-200 rounded-lg px-3 py-2.5">
                            <p id="plant-quantity-error" class="text-sm text-red-600"></p>
                    </div>

                    <div>
                        <label for="plant-price" class="block text-sm font-medium mb-1">Unit price (DH)</label>
                        <input type="number" id="plant-price" name="price"  step="0.01" 
                            class="w-full border border-gray-200 rounded-lg px-3 py-2.5">
                            <p id="plant-price-error" class="text-sm text-red-600"></p>
                    </div>
                </div>

                <div>
                    <label for="plant-image" class="block text-sm font-medium mb-1">Image URL (optional)</label>
                    <input type="url" id="plant-image" name="image"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2.5">
                        <p id="plant-image-error" class="text-sm text-red-600"></p>
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-4">

                    <button type="button" id="close-dialog-btn"
                        class="border border-gray-200 text-gray-600 px-5 py-2.5 rounded-lg hover:bg-gray-50 transition">
                        Cancel
                    </button>

                    <button type="submit"
                        class="bg-[#315C3B] text-white font-semibold px-5 py-2.5 rounded-lg hover:bg-[#24482E] transition">
                        Save plant
                    </button>

                </div>

            </form>

        </div>
    </dialog>

    <script type="module" src="./js/main.js"></script>

</body>

</html>
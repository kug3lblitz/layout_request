<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <x-slot name="header">
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        {{ __('Submit a New Layout Request') }}
                    </h2>
                </x-slot>

                <div class="space-y-6">
                    @if(session()->has('message'))
                    <div class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg" role="alert">
                        {{ session('message') }}
                    </div>
                    @endif
                    @if(session()->has('error'))
                    <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg" role="alert">
                        {{ session('error') }}
                    </div>
                    @endif
                    <div>
                        <x-input-label for="cname" :value="__('Customer Name')" />
                        <x-text-input id="cname" wire:model="cname" type="text" class="mt-1 block w-full" required />
                        <x-input-error :messages="$errors->get('cname')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="order_number" :value="__('Order# (PO/SO)')" />
                        <x-text-input id="order_number" wire:model="order_number" type="text" class="mt-1 block w-full" required />
                        <x-input-error :messages="$errors->get('order_number')" class="mt-2" />
                    </div>

                    <div>
                        <p>General Details</p>
                        <x-input-label for="pool_shape" :value="__('Pool Shape')" />
                        <select id="pool_shape" wire:model="pool_shape" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                            <option value="Rectangle">Rectangle</option>
                            <option value="Grecian">Grecian</option>
                            <option value="Roman">Roman End</option>
                            <option value="Hampton">Hampton</option>
                            <option value="True L">True L</option>
                            <option value="Lazy L">Lazy L</option>
                            <option value="Tee">Tee</option>
                            <option value="Kidney">Kidney</option>
                            <option value="Flat Back Kidney">Flat Back Kidney</option>
                            <option value="Oval">Oval</option>
                            <option value="Spa/Hot Tub">Spa/Hot Tub</option>
                            <option value="Gold Coast">Gold Coast</option>
                            <option value="Mountain Loch">Mountain Loch</option>
                            <option value="Mountain Lake">Mountain Lake</option>
                            <option value="Malibu">Malibu</option>
                            <option value="Oasis">Oasis</option>
                            <option value="Lagoon">Lagoon/Ameba</option>
                            <option value="Dubai">Dubai</option>
                            <option value="Round">Round</option>
                            <option value="Lap">Lap</option>
                            <option value="L Shaped Lap">L Shaped Lap</option>
                            <option value="Small Plunge Pools">Small Plunge Pools</option>
                            <option value="Custom">Custom</option>
                        </select>
                        <x-input-error :messages="$errors->get('pool_shape')" class="mt-2" />

                        <p>Dimensions</p>
                        <div class="grid grid-cols-2 gap-4 mt-4">
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <x-input-label for="width_feet" :value="__('Width (ft)')" />
                                    <x-text-input id="width_feet" wire:model="width_feet" type="number" min="0" class="mt-1 block w-full" required />
                                    <x-input-error :messages="$errors->get('width_feet')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="width_inches" :value="__('Width (in)')" />
                                    <x-text-input id="width_inches" wire:model="width_inches" type="number" min="0" max="11" class="mt-1 block w-full" />
                                    <x-input-error :messages="$errors->get('width_inches')" class="mt-2" />
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <x-input-label for="length_feet" :value="__('Length (ft)')" />
                                    <x-text-input id="length_feet" wire:model="length_feet" type="number" min="0" class="mt-1 block w-full" required />
                                    <x-input-error :messages="$errors->get('length_feet')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="length_inches" :value="__('Length (in)')" />
                                    <x-text-input id="length_inches" wire:model="length_inches" type="number" min="0" max="11" class="mt-1 block w-full" />
                                    <x-input-error :messages="$errors->get('length_inches')" class="mt-2" />
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <x-input-label for="shallow_depth_feet" :value="__('Shallow Depth (ft)')" />
                                    <x-text-input id="shallow_depth_feet" wire:model="shallow_depth_feet" type="number" min="0" class="mt-1 block w-full" required />
                                    <x-input-error :messages="$errors->get('shallow_depth_feet')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="shallow_depth_inches" :value="__('Shallow Depth (in)')" />
                                    <x-text-input id="shallow_depth_inches" wire:model="shallow_depth_inches" type="number" min="0" max="11" class="mt-1 block w-full" />
                                    <x-input-error :messages="$errors->get('shallow_depth_inches')" class="mt-2" />
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <x-input-label for="deep_depth_feet" :value="__('Deep Depth (ft)')" />
                                    <x-text-input id="deep_depth_feet" wire:model="deep_depth_feet" type="number" min="0" class="mt-1 block w-full" required />
                                    <x-input-error :messages="$errors->get('deep_depth_feet')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="deep_depth_inches" :value="__('Deep Depth (in)')" />
                                    <x-text-input id="deep_depth_inches" wire:model="deep_depth_inches" type="number" min="0" max="11" class="mt-1 block w-full" />
                                    <x-input-error :messages="$errors->get('deep_depth_inches')" class="mt-2" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="panel_line" :value="__('Panel Line')" />
                            <select id="panel_line" wire:model="panel_line" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="Samson Steel 14 Gauge">Samson Steel 14 Gauge</option>
                                <option value="Atlas Steel 18 Gauge">Atlas Steel 18 Gauge</option>
                                <option value="Samson Steel 48 Wall">Samson Steel 48" Wall</option>
                                <option value="100 Hydra Series">100 Hydra Series</option>
                                <option value="200 E Series">200 E Series</option>
                                <option value="500 Pinnacle Series">500 Pinnacle Series</option>
                                <option value="825 Series">825 Series</option>
                                <option value="850 Series">850 Series</option>
                                <option value="875 Series">875 Series</option>
                                <option value="950 Series">950 Series</option>
                            </select>
                            <x-input-error :messages="$errors->get('panel_line')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="dig_type" :value="__('Dig Type')" />
                            <select id="dig_type" wire:model="dig_type" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="Diving">Diving</option>
                                <option value="Non-Diving">Non-Diving</option>
                                <option value="Sport Bottom">Sport Bottom</option>
                                <option value="Wedge">Wedge</option>
                                <option value="Flat Bottom">Flat Bottom</option>
                                <option value="Other">Other</option>
                            </select>
                            <x-input-error :messages="$errors->get('dig_type')" class="mt-2" />
                        </div>
                    </div>

                    <!-- Corners section with JavaScript for dynamic display -->
                    <div class="mt-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="corners" :value="__('Corners')" />
                                <select id="corners" wire:model="corners" onchange="toggleCornerSizes()" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                    <option value="">Select corner type</option>
                                    <option value="Radius">Radius</option>
                                    <option value="Diagonal">Diagonal</option>
                                    <option value="Free Form">Free Form</option>
                                    <option value="Square">Square</option>
                                </select>
                                <x-input-error :messages="$errors->get('corners')" class="mt-2" />
                            </div>

                            <div>
                                <!-- Radius Sizes -->
                                <div id="radius_sizes" style="display: {{ isset($corners) && $corners === 'Radius' ? 'block' : 'none' }};">
                                    <x-input-label :value="__('Radius Sizes')" />
                                    <div class="mt-2 space-y-2">
                                        <div class="flex items-center">
                                            <input id="radius_size_6in" name="corner_size" type="radio" wire:model="corner_size" value="6in" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                            <label for="radius_size_6in" class="ml-2 block text-sm text-gray-900">6"</label>
                                        </div>
                                        <div class="flex items-center">
                                            <input id="radius_size_4ft" name="corner_size" type="radio" wire:model="corner_size" value="4ft" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                            <label for="radius_size_4ft" class="ml-2 block text-sm text-gray-900">4'</label>
                                        </div>
                                        <div class="flex items-center">
                                            <input id="radius_size_2ft" name="corner_size" type="radio" wire:model="corner_size" value="2ft" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                            <label for="radius_size_2ft" class="ml-2 block text-sm text-gray-900">2'</label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Diagonal Sizes -->
                                <div id="diagonal_sizes" style="display: {{ isset($corners) && $corners === 'Diagonal' ? 'block' : 'none' }};">
                                    <x-input-label :value="__('Diagonal Sizes')" />
                                    <div class="mt-2 space-y-2">
                                        <div class="flex items-center">
                                            <input id="diagonal_size_4ft" name="corner_size" type="radio" wire:model="corner_size" value="4ft" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                            <label for="diagonal_size_4ft" class="ml-2 block text-sm text-gray-900">4'</label>
                                        </div>
                                        <div class="flex items-center">
                                            <input id="diagonal_size_6ft" name="corner_size" type="radio" wire:model="corner_size" value="6ft" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                            <label for="diagonal_size_6ft" class="ml-2 block text-sm text-gray-900">6'</label>
                                        </div>
                                        <div class="flex items-center">
                                            <input id="diagonal_size_8ft" name="corner_size" type="radio" wire:model="corner_size" value="8ft" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                            <label for="diagonal_size_8ft" class="ml-2 block text-sm text-gray-900">8'</label>
                                        </div>
                                    </div>
                                </div>

                                <script>
                                // Initialize the display based on current value (if any)
                                document.addEventListener('DOMContentLoaded', function() {
                                    toggleCornerSizes();
                                });

                                function toggleCornerSizes() {
                                    var cornerType = document.getElementById('corners').value;
                                    var radiusSizes = document.getElementById('radius_sizes');
                                    var diagonalSizes = document.getElementById('diagonal_sizes');

                                    radiusSizes.style.display = (cornerType === 'Radius') ? 'block' : 'none';
                                    diagonalSizes.style.display = (cornerType === 'Diagonal') ? 'block' : 'none';
                                }

                                // Listen for Livewire updates
                                document.addEventListener('livewire:load', function() {
                                    Livewire.hook('message.processed', function(message, component) {
                                        toggleCornerSizes();
                                    });
                                });
                                </script>
                            </div>
                        </div>
                    </div>

                    <x-input-label for="coping" :value="__('Coping')" />
                    <select id="coping" wire:model="coping" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                        <option value="Bullnose/Flex">Bullnose/Flex</option>
                        <option value="Cantilever">Cantilever</option>
                    </select>
                    <x-input-error :messages="$errors->get('coping')" class="mt-2" />

                    <p>Brace Options</p>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="deck_support" :value="__('Deck Support')" />
                            <select id="deck_support" wire:model="deck_support" wire:change="$refresh" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="none">No Deck Supports Needed</option>
                                <option value="HPSFODS(00002635)">HPSFODS (00002635) - one piece deck support</option>
                            </select>
                            <x-input-error :messages="$errors->get('deck_support')" class="mt-2" />
                        </div>

                        @if($deck_support && $deck_support !== 'none')
                        <div>
                            <x-input-label for="deck_support_quantity" :value="__('Quantity')" />
                            <x-text-input id="deck_support_quantity" wire:model="deck_support_quantity" type="number" min="1" class="mt-1 block w-full" />
                            <x-input-error :messages="$errors->get('deck_support_quantity')" class="mt-2" />
                        </div>
                        @endif
                    </div>

                    <x-input-label for="auto_cover" :value="__('Auto Cover (Optional)')" />
                    <select id="auto_cover" wire:model="auto_cover" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="No">No</option>
                        <option value="Yes">Yes</option>
                    </select>
                    <x-input-error :messages="$errors->get('auto_cover')" class="mt-2" />

                    <x-input-label for="steps" :value="__('Steps (Optional - Click Add Step to include steps in your pool design)')" />
                    <div class="mt-2">
                        <div class="mb-4">
                            <button type="button" wire:click="addStep" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Add Step
                            </button>
                        </div>

                        @if(count($steps) > 0)
                        <div class="space-y-6">
                            @foreach($steps as $index => $step)
                            <div class="p-4 border border-gray-200 rounded-md bg-gray-50">
                                <div class="flex justify-between items-center mb-3">
                                    <h3 class="font-medium">Step {{ $index + 1 }}</h3>
                                    <button type="button" wire:click="removeStep({{ $index }})" class="text-red-600 hover:text-red-800">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <x-input-label for="steps.{{ $index }}.material" :value="__('Material')" />
                                        <div class="mt-2 space-y-2">
                                            <div class="flex items-center">
                                                <input id="steps.{{ $index }}.material_steel_open" name="steps.{{ $index }}.material" type="radio" wire:model.live="steps.{{ $index }}.material" value="Steel - Open Pour" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                                <label for="steps.{{ $index }}.material_steel_open" class="ml-2 block text-sm text-gray-900">Steel - Open-Pour</label>
                                            </div>
                                            <div class="flex items-center">
                                                <input id="steps.{{ $index }}.material_steel_emboss" name="steps.{{ $index }}.material" type="radio" wire:model.live="steps.{{ $index }}.material" value="Steel - Emboss" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                                <label for="steps.{{ $index }}.material_steel_emboss" class="ml-2 block text-sm text-gray-900">Steel - Emboss</label>
                                            </div>
                                            <div class="flex items-center">
                                                <input id="steps.{{ $index }}.material_steel_closed" name="steps.{{ $index }}.material" type="radio" wire:model.live="steps.{{ $index }}.material" value="Steel - Closed-Top" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                                <label for="steps.{{ $index }}.material_steel_closed" class="ml-2 block text-sm text-gray-900">Steel - Closed-Top</label>
                                            </div>
                                            <div class="flex items-center">
                                                <input id="steps.{{ $index }}.material_polymer" name="steps.{{ $index }}.material" type="radio" wire:model.live="steps.{{ $index }}.material" value="Polymer" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                                <label for="steps.{{ $index }}.material_polymer" class="ml-2 block text-sm text-gray-900">Polymer</label>
                                            </div>
                                            <div class="flex items-center">
                                                <input id="steps.{{ $index }}.material_polypour" name="steps.{{ $index }}.material" type="radio" wire:model.live="steps.{{ $index }}.material" value="Polymer - Open Pour" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                                <label for="steps.{{ $index }}.material_polypour" class="ml-2 block text-sm text-gray-900">Open-Pour Polymer</label>
                                            </div>
                                        </div>

                                        <div class="mt-4">
                                            <x-input-label for="steps.{{ $index }}.length" :value="__('Length (imperial feet)')" />
                                            <div class="flex items-center space-x-3">
                                                <input type="range" id="steps.{{ $index }}.length_slider" wire:model.live="steps.{{ $index }}.length" min="8" max="24" step="2" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer">
                                                <input type="number" id="steps.{{ $index }}.length_input" wire:model.live="steps.{{ $index }}.length" min="8" max="24" step="2" class="w-16 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" readonly>
                                            </div>
                                            <div class="text-xs text-gray-500 mt-1">8ft - 24ft (in 2ft increments)</div>
                                            <x-input-error :messages="$errors->get('steps.'.$index.'.length')" class="mt-2" />
                                        </div>
                                    </div>

                                    <div>
                                        <x-input-label for="steps.{{ $index }}.primary_location" :value="__('Location')" />
                                        <select id="steps.{{ $index }}.primary_location" wire:model="steps.{{ $index }}.primary_location" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                            <option value="Designer's Choice">Designer's Choice</option>
                                            <option value="Shallow End">Shallow End</option>
                                            <option value="Deep End">Deep End</option>
                                            <option value="Center">Center</option>
                                        </select>
                                        <x-input-error :messages="$errors->get('steps.'.$index.'.primary_location')" class="mt-2" />

                                        <x-input-label for="steps.{{ $index }}.secondary_location" :value="__('Alignment')" class="mt-4" />
                                        <select id="steps.{{ $index }}.secondary_location" wire:model="steps.{{ $index }}.secondary_location" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                            <option value="Designer's Choice">Designer's Choice</option>
                                            <option value="Left Corner">Left Corner</option>
                                            <option value="Right Corner">Right Corner</option>
                                            <option value="Center">Center</option>
                                            <option value="Left Side">Left Side</option>
                                            <option value="Right Side">Right Side</option>
                                        </select>
                                        <x-input-error :messages="$errors->get('steps.'.$index.'.secondary_location')" class="mt-2" />
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <p class="text-gray-500 italic">No steps added yet.</p>
                        @endif
                    </div>
                    <x-input-error :messages="$errors->get('steps')" class="mt-2" />

                    <x-input-label for="benches" :value="__('Swimouts/Bench (Optional - Click Add Bench to include benches in your pool design)')" />
                    <div class="mt-2">
                        <div class="mb-4">
                            <button type="button" wire:click="addBench" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Add Bench
                            </button>
                        </div>

                        @if(count($benches) > 0)
                        <div class="space-y-6">
                            @foreach($benches as $index => $bench)
                            <div class="p-4 border border-gray-200 rounded-md bg-gray-50">
                                <div class="flex justify-between items-center mb-3">
                                    <h3 class="font-medium">Bench {{ $index + 1 }}</h3>
                                    <button type="button" wire:click="removeBench({{ $index }})" class="text-red-600 hover:text-red-800">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <x-input-label for="benches.{{ $index }}.material" :value="__('Material')" />
                                        <div class="mt-2 space-y-2">
                                            <div class="flex items-center">
                                                <input id="benches.{{ $index }}.material_steel_open" name="benches.{{ $index }}.material" type="radio" wire:model.live="benches.{{ $index }}.material" value="Steel - Open Pour" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                                <label for="benches.{{ $index }}.material_steel_open" class="ml-2 block text-sm text-gray-900">Steel - Open-Pour</label>
                                            </div>
                                            <div class="flex items-center">
                                                <input id="benches.{{ $index }}.material_steel_emboss" name="benches.{{ $index }}.material" type="radio" wire:model.live="benches.{{ $index }}.material" value="Steel - Emboss" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                                <label for="benches.{{ $index }}.material_steel_emboss" class="ml-2 block text-sm text-gray-900">Steel - Emboss</label>
                                            </div>
                                            <div class="flex items-center">
                                                <input id="benches.{{ $index }}.material_steel_closed" name="benches.{{ $index }}.material" type="radio" wire:model.live="benches.{{ $index }}.material" value="Steel - Closed-top" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                                <label for="benches.{{ $index }}.material_steel_closed" class="ml-2 block text-sm text-gray-900">Steel - Closed-Top</label>
                                            </div>
                                            <div class="flex items-center">
                                                <input id="benches.{{ $index }}.material_polymer" name="benches.{{ $index }}.material" type="radio" wire:model.live="benches.{{ $index }}.material" value="Polymer" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                                <label for="benches.{{ $index }}.material_polymer" class="ml-2 block text-sm text-gray-900">Polymer</label>
                                            </div>
                                            <div class="flex items-center">
                                                <input id="benches.{{ $index }}.material_polypour" name="benches.{{ $index }}.material" type="radio" wire:model.live="benches.{{ $index }}.material" value="Polymer - Open Pour" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                                <label for="benches.{{ $index }}.material_polypour" class="ml-2 block text-sm text-gray-900">Open-Pour Polymer</label>
                                            </div>
                                        </div>

                                        <div class="mt-4">
                                            <x-input-label for="benches.{{ $index }}.length" :value="__('Length (imperial feet)')" />
                                            <div class="flex items-center space-x-3">
                                                <input type="range" id="benches.{{ $index }}.length_slider" wire:model.live="benches.{{ $index }}.length" min="8" max="24" step="2" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer">
                                                <input type="number" id="benches.{{ $index }}.length_input" wire:model.live="benches.{{ $index }}.length" min="8" max="24" step="2" class="w-16 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" readonly>
                                            </div>
                                            <div class="text-xs text-gray-500 mt-1">8ft - 24ft (in 2ft increments)</div>
                                            <x-input-error :messages="$errors->get('benches.'.$index.'.length')" class="mt-2" />
                                        </div>
                                    </div>

                                    <div>
                                        <x-input-label for="benches.{{ $index }}.primary_location" :value="__('Location')" />
                                        <select id="benches.{{ $index }}.primary_location" wire:model="benches.{{ $index }}.primary_location" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                            <option value="Designer's Choice">Designer's Choice</option>
                                            <option value="Shallow End">Shallow End</option>
                                            <option value="Deep End">Deep End</option>
                                            <option value="Center">Center</option>
                                        </select>
                                        <x-input-error :messages="$errors->get('benches.'.$index.'.primary_location')" class="mt-2" />

                                        <x-input-label for="benches.{{ $index }}.secondary_location" :value="__('Alignment')" class="mt-4" />
                                        <select id="benches.{{ $index }}.secondary_location" wire:model="benches.{{ $index }}.secondary_location" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                            <option value="Designer's Choice">Designer's Choice</option>
                                            <option value="Left Corner">Left Corner</option>
                                            <option value="Right Corner">Right Corner</option>
                                            <option value="Center">Center</option>
                                            <option value="Left Side">Left Side</option>
                                            <option value="Right Side">Right Side</option>
                                        </select>
                                        <x-input-error :messages="$errors->get('benches.'.$index.'.secondary_location')" class="mt-2" />
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <p class="text-gray-500 italic">No benches added yet.</p>
                        @endif
                    </div>
                    <x-input-error :messages="$errors->get('benches')" class="mt-2" />

                    <div>
                        <x-input-label for="tanning_ledge" :value="__('Tanning Ledge')" />
                        <div class="mt-2 space-y-2">
                            <div class="flex items-center">
                                <input id="tanning_ledge_no" name="tanning_ledge" type="radio" wire:model.live="tanning_ledge" value="No" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                <label for="tanning_ledge_no" class="ml-2 block text-sm text-gray-900">No</label>
                            </div>
                            <div class="flex items-center">
                                <input id="tanning_ledge_yes" name="tanning_ledge" type="radio" wire:model.live="tanning_ledge" value="Yes" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                <label for="tanning_ledge_yes" class="ml-2 block text-sm text-gray-900">Yes</label>
                            </div>
                        </div>

                        @if($tanning_ledge === 'Yes')
                        <div class="mt-4 p-4 border border-gray-200 rounded-md bg-gray-50">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <x-input-label for="tanning_ledge_primary_location" :value="__('Location')" />
                                    <select id="tanning_ledge_primary_location" wire:model="tanning_ledge_primary_location" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                        <option value="">Select Location</option>
                                        <option value="Designer's Choice">Designer's Choice</option>
                                        <option value="Shallow End">Shallow End</option>
                                        <option value="Deep End">Deep End</option>
                                        <option value="Center">Center</option>
                                    </select>
                                    <x-input-error :messages="$errors->get('tanning_ledge_primary_location')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="tanning_ledge_secondary_location" :value="__('Alignment')" />
                                    <select id="tanning_ledge_secondary_location" wire:model="tanning_ledge_secondary_location" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                        <option value="">Select Alignment</option>
                                        <option value="Designer's Choice">Designer's Choice</option>
                                        <option value="Left Corner">Left Corner</option>
                                        <option value="Right Corner">Right Corner</option>
                                        <option value="Center">Center</option>
                                        <option value="Left Side">Left Side</option>
                                        <option value="Right Side">Right Side</option>
                                    </select>
                                    <x-input-error :messages="$errors->get('tanning_ledge_secondary_location')" class="mt-2" />
                                </div>
                            </div>
                        </div>
                        @endif
                        <x-input-error :messages="$errors->get('tanning_ledge')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="skimmers" :value="__('Skimmers (Optional - Click Add Skimmer to include skimmers in your pool design)')" />
                        <div class="mt-2">
                            <div class="mb-4">
                                <button type="button" wire:click="addSkimmer" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                    Add Skimmer
                                </button>
                            </div>

                            @if(count($skimmers) > 0)
                            <div class="space-y-6">
                                @foreach($skimmers as $index => $skimmer)
                                <div class="p-4 border border-gray-200 rounded-md bg-gray-50">
                                    <div class="flex justify-between items-center mb-3">
                                        <h3 class="font-medium">Skimmer {{ $index + 1 }}</h3>
                                        <button type="button" wire:click="removeSkimmer({{ $index }})" class="text-red-600 hover:text-red-800">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <x-input-label for="skimmers.{{ $index }}.type" :value="__('Type')" />
                                            <div class="mt-2 space-y-2">
                                                <div class="flex items-center">
                                                    <input id="skimmers.{{ $index }}.type_aqua_genie" name="skimmers.{{ $index }}.type" type="radio" wire:model.live="skimmers.{{ $index }}.type" value="Aqua Genie" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                                    <label for="skimmers.{{ $index }}.type_aqua_genie" class="ml-2 block text-sm text-gray-900">Aqua Genie</label>
                                                </div>
                                                <div class="flex items-center">
                                                    <input id="skimmers.{{ $index }}.type_1084" name="skimmers.{{ $index }}.type" type="radio" wire:model.live="skimmers.{{ $index }}.type" value="1084" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                                    <label for="skimmers.{{ $index }}.type_1084" class="ml-2 block text-sm text-gray-900">1084</label>
                                                </div>
                                                <div class="flex items-center">
                                                    <input id="skimmers.{{ $index }}.type_1085" name="skimmers.{{ $index }}.type" type="radio" wire:model.live="skimmers.{{ $index }}.type" value="1085" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                                    <label for="skimmers.{{ $index }}.type_1085" class="ml-2 block text-sm text-gray-900">1085</label>
                                                </div>
                                            </div>
                                            <x-input-error :messages="$errors->get('skimmers.'.$index.'.type')" class="mt-2" />
                                        </div>

                                        <div>
                                            <x-input-label for="skimmers.{{ $index }}.primary_location" :value="__('Location')" />
                                            <select id="skimmers.{{ $index }}.primary_location" wire:model="skimmers.{{ $index }}.primary_location" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                                <option value="">Select Location</option>
                                                <option value="Designer's Choice">Designer's Choice</option>
                                                <option value="Shallow End">Shallow End</option>
                                                <option value="Deep End">Deep End</option>
                                                <option value="Center">Center</option>
                                            </select>
                                            <x-input-error :messages="$errors->get('skimmers.'.$index.'.primary_location')" class="mt-2" />

                                            <x-input-label for="skimmers.{{ $index }}.secondary_location" :value="__('Alignment')" class="mt-4" />
                                            <select id="skimmers.{{ $index }}.secondary_location" wire:model="skimmers.{{ $index }}.secondary_location" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                                <option value="">Select Alignment</option>
                                                <option value="Designer's Choice">Designer's Choice</option>
                                                <option value="Left Corner">Left Corner</option>
                                                <option value="Right Corner">Right Corner</option>
                                                <option value="Center">Center</option>
                                                <option value="Left Side">Left Side</option>
                                                <option value="Right Side">Right Side</option>
                                            </select>
                                            <x-input-error :messages="$errors->get('skimmers.'.$index.'.secondary_location')" class="mt-2" />
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @else
                            <p class="text-gray-500 italic">No skimmers added yet.</p>
                            @endif
                        </div>
                        <x-input-error :messages="$errors->get('skimmers')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="inlets" :value="__('Inlets/Outlets (Optional - Click Add Inlet/Outlet to include inlets/outlets in your pool design)')" />
                        <div class="mt-2">
                            <div class="mb-4">
                                <button type="button" wire:click="addInlet" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                    Add Inlet/Outlet
                                </button>
                            </div>

                            @if(count($inlets) > 0)
                            <div class="space-y-6">
                                @foreach($inlets as $index => $inlet)
                                <div class="p-4 border border-gray-200 rounded-md bg-gray-50">
                                    <div class="flex justify-between items-center mb-3">
                                        <h3 class="font-medium">Inlet/Outlet {{ $index + 1 }}</h3>
                                        <button type="button" wire:click="removeInlet({{ $index }})" class="text-red-600 hover:text-red-800">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <x-input-label for="inlets.{{ $index }}.primary_location" :value="__('Location')" />
                                            <select id="inlets.{{ $index }}.primary_location" wire:model="inlets.{{ $index }}.primary_location" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                                <option value="">Select Location</option>
                                                <option value="Designer's Choice">Designer's Choice</option>
                                                <option value="Shallow End">Shallow End</option>
                                                <option value="Deep End">Deep End</option>
                                                <option value="Center">Center</option>
                                            </select>
                                            <x-input-error :messages="$errors->get('inlets.'.$index.'.primary_location')" class="mt-2" />
                                        </div>

                                        <div>
                                            <x-input-label for="inlets.{{ $index }}.secondary_location" :value="__('Alignment')" />
                                            <select id="inlets.{{ $index }}.secondary_location" wire:model="inlets.{{ $index }}.secondary_location" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                                <option value="">Select Alignment</option>
                                                <option value="Designer's Choice">Designer's Choice</option>
                                                <option value="Left Corner">Left Corner</option>
                                                <option value="Right Corner">Right Corner</option>
                                                <option value="Center">Center</option>
                                                <option value="Left Side">Left Side</option>
                                                <option value="Right Side">Right Side</option>
                                            </select>
                                            <x-input-error :messages="$errors->get('inlets.'.$index.'.secondary_location')" class="mt-2" />
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @else
                            <p class="text-gray-500 italic">No inlets/outlets added yet.</p>
                            @endif
                        </div>
                        <x-input-error :messages="$errors->get('inlets')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="lights" :value="__('Large Lights (Optional - Click Add Light to include large lights in your pool design)')" />
                        <div class="mt-2">
                            <div class="mb-4">
                                <button type="button" wire:click="addLight" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                    Add Light
                                </button>
                            </div>

                            @if(count($lights) > 0)
                            <div class="space-y-6">
                                @foreach($lights as $index => $light)
                                <div class="p-4 border border-gray-200 rounded-md bg-gray-50">
                                    <div class="flex justify-between items-center mb-3">
                                        <h3 class="font-medium">Large Light {{ $index + 1 }}</h3>
                                        <button type="button" wire:click="removeLight({{ $index }})" class="text-red-600 hover:text-red-800">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <x-input-label for="lights.{{ $index }}.primary_location" :value="__('Location')" />
                                            <select id="lights.{{ $index }}.primary_location" wire:model="lights.{{ $index }}.primary_location" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                                <option value="">Select Location</option>
                                                <option value="Designer's Choice">Designer's Choice</option>
                                                <option value="Shallow End">Shallow End</option>
                                                <option value="Deep End">Deep End</option>
                                                <option value="Center">Center</option>
                                            </select>
                                            <x-input-error :messages="$errors->get('lights.'.$index.'.primary_location')" class="mt-2" />
                                        </div>

                                        <div>
                                            <x-input-label for="lights.{{ $index }}.secondary_location" :value="__('Alignment')" />
                                            <select id="lights.{{ $index }}.secondary_location" wire:model="lights.{{ $index }}.secondary_location" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                                <option value="">Select Alignment</option>
                                                <option value="Designer's Choice">Designer's Choice</option>
                                                <option value="Left Corner">Left Corner</option>
                                                <option value="Right Corner">Right Corner</option>
                                                <option value="Center">Center</option>
                                                <option value="Left Side">Left Side</option>
                                                <option value="Right Side">Right Side</option>
                                            </select>
                                            <x-input-error :messages="$errors->get('lights.'.$index.'.secondary_location')" class="mt-2" />
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @else
                            <p class="text-gray-500 italic">No large lights added yet.</p>
                            @endif
                        </div>
                        <x-input-error :messages="$errors->get('lights')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="ladders" :value="__('In-wall Ladders (Optional - Click Add Ladder to include in-wall ladders in your pool design)')" />
                        <div class="mt-2">
                            <div class="mb-4">
                                <button type="button" wire:click="addLadder" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                    Add Ladder
                                </button>
                            </div>

                            @if(count($ladders) > 0)
                            <div class="space-y-6">
                                @foreach($ladders as $index => $ladder)
                                <div class="p-4 border border-gray-200 rounded-md bg-gray-50">
                                    <div class="flex justify-between items-center mb-3">
                                        <h3 class="font-medium">In-wall Ladder {{ $index + 1 }}</h3>
                                        <button type="button" wire:click="removeLadder({{ $index }})" class="text-red-600 hover:text-red-800">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </div>

                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <x-input-label for="ladders.{{ $index }}.primary_location" :value="__('Location')" />
                                            <select id="ladders.{{ $index }}.primary_location" wire:model="ladders.{{ $index }}.primary_location" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                                <option value="">Select Location</option>
                                                <option value="Designer's Choice">Designer's Choice</option>
                                                <option value="Shallow End">Shallow End</option>
                                                <option value="Deep End">Deep End</option>
                                                <option value="Center">Center</option>
                                            </select>
                                            <x-input-error :messages="$errors->get('ladders.'.$index.'.primary_location')" class="mt-2" />
                                        </div>

                                        <div>
                                            <x-input-label for="ladders.{{ $index }}.secondary_location" :value="__('Alignment')" />
                                            <select id="ladders.{{ $index }}.secondary_location" wire:model="ladders.{{ $index }}.secondary_location" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                                <option value="">Select Alignment</option>
                                                <option value="Designer's Choice">Designer's Choice</option>
                                                <option value="Left Corner">Left Corner</option>
                                                <option value="Right Corner">Right Corner</option>
                                                <option value="Center">Center</option>
                                                <option value="Left Side">Left Side</option>
                                                <option value="Right Side">Right Side</option>
                                            </select>
                                            <x-input-error :messages="$errors->get('ladders.'.$index.'.secondary_location')" class="mt-2" />
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @else
                            <p class="text-gray-500 italic">No in-wall ladders added yet.</p>
                            @endif
                        </div>
                        <x-input-error :messages="$errors->get('ladders')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="layout_type" :value="__('Layout')" />
                        <div class="mt-2 space-y-2">
                            <div class="flex items-center">
                                <input id="layout_type_hydra" name="layout_type" type="radio" wire:model="layout_type" value="hydra" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                <label for="layout_type_hydra" class="ml-2 block text-sm text-gray-900">Hydra Layout</label>
                            </div>
                            <div class="flex items-center">
                                <input id="layout_type_drawing" name="layout_type" type="radio" wire:model="layout_type" value="drawing" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                <label for="layout_type_drawing" class="ml-2 block text-sm text-gray-900">Exactly like attached drawing(s)</label>
                            </div>
                        </div>
                        <x-input-error :messages="$errors->get('layout_type')" class="mt-2" />
                    </div>

                    <div class="flex items-center mt-4">
                        <input id="express_kit" name="express_kit" type="checkbox" wire:model="express_kit" class="h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                        <label for="express_kit" class="ml-2 block text-sm text-gray-900">Express Kit</label>
                        <x-input-error :messages="$errors->get('express_kit')" class="mt-2 ml-2" />
                    </div>

                    <div>
                        <x-input-label for="description" :value="__('Description, Notes, or other Comments (Optional)')" />
                        <textarea id="description" wire:model="description" rows="4" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"></textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>


                    <div>
                        <x-input-label for="attachments" :value="__('Attachments (Optional - select multiple files with ctrl + click, or click and drag if needed)')" />
                        <input id="attachments" wire:model="attachments" type="file" multiple class="mt-1 block w-full" />
                        <div wire:loading wire:target="attachments" class="mt-2 text-sm text-gray-500">Uploading...</div>
                        <x-input-error :messages="$errors->get('attachments.*')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-4">
                            <button wire:click="submitRequest" type="button" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150" wire:loading.attr="disabled">
                                <span wire:loading wire:target="submitRequest" class="mr-2">
                                    <svg class="animate-spin -ml-1 h-4 w-4 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </span>
                                {{ __('Submit Request') }}
                            </button>

                        @if($errors->any())
                        <div class="text-red-500">
                            Please correct the errors above before submitting.
                        </div>
                        @endif

                        <button type="button" wire:click="saveDraft" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            <span wire:loading wire:target="saveDraft" class="mr-2">
                                <svg class="animate-spin -ml-1 h-4 w-4 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </span>
                            {{ __('Save Draft') }}
                        </button>

                        @if($request_id)
                            <div class="ml-2 text-sm text-gray-600">
                                Last saved: {{ now()->format('M d, Y h:i A') }} UTC
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

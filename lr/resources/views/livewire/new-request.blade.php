<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <x-slot name="header">
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        {{ __('Submit a New Layout Request') }}
                    </h2>
                </x-slot>

                <form wire:submit.prevent="submitRequest" class="space-y-6">
                    <div>
                        <x-input-label for="cname" :value="__('Customer Name')" />
                        <x-text-input id="cname" wire:model="cname" type="text" class="mt-1 block w-full" required />
                        <x-input-error :messages="$errors->get('cname')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="order" :value="__('Order (PO/SO)')" />
                        <x-text-input id="order" wire:model="order" type="text" class="mt-1 block w-full" required />
                        <x-input-error :messages="$errors->get('order')" class="mt-2" />
                    </div>

                    <div>
                        <p>General Details</p>
                        <x-input-label for="pool_shape" :value="__('Pool Shape')" />
                        <select id="pool_shape" wire:model="pool_shape" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                            <option value="rectangle">Rectangle</option>
                            <option value="grecian">Grecian</option>
                            <option value="roman">Roman End</option>
                            <option value="hampton">Hampton</option>
                            <option value="truel">True L</option>
                            <option value="lazyl">Lazy L</option>
                            <option value="tee">Tee</option>
                            <option value="kidney">Kidney</option>
                            <option value="fbkidney">Flat Back Kidney</option>
                            <option value="oval">Oval</option>
                            <option value="spa">Spa/Hot Tub</option>
                            <option value="agcoast">Gold Coast</option>
                            <option value="mloch">Mountain Loch</option>
                            <option value="mlake">Mountain Lake</option>
                            <option value="malibu">Malibu</option>
                            <option value="oasis">Oasis</option>
                            <option value="lagoon">Lagoon/Ameba</option>
                            <option value="dubai">Dubai</option>
                            <option value="round">Round</option>
                            <option value="lap">Lap</option>
                            <option value="lshapedlap">L Shaped Lap</option>
                            <option value="smallplunge">Small Plunge Pools</option>
                            <option value="custom">Custom</option>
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
                                    <x-text-input id="width_inches" wire:model="width_inches" type="number" min="0" max="11" class="mt-1 block w-full" required />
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
                                    <x-text-input id="length_inches" wire:model="length_inches" type="number" min="0" max="11" class="mt-1 block w-full" required />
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
                                    <x-text-input id="shallow_depth_inches" wire:model="shallow_depth_inches" type="number" min="0" max="11" class="mt-1 block w-full" required />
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
                                    <x-text-input id="deep_depth_inches" wire:model="deep_depth_inches" type="number" min="0" max="11" class="mt-1 block w-full" required />
                                    <x-input-error :messages="$errors->get('deep_depth_inches')" class="mt-2" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                    <x-input-label for="panel_line" :value="__('Panel Line')" />
                    <select id="panel_line" wire:model="panel_line" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                        <option value="ss14">Samson Steel 14 Gauge</option>
                        <option value="as18">Atlas Steel 18 Gauge</option>
                        <option value="ss48">Samson Steel 48" Wall</option>
                        <option value="100h">100 Hydra Series</option>
                        <option value="200e">200 E Series</option>
                        <option value="500p">500 Pinnacle Series</option>
                        <option value="825s">825 Series</option>
                        <option value="850s">850 Series</option>
                        <option value="875s">875 Series</option>
                        <option value="950s">950 Series</option>
                    </select>
                    <x-input-error :messages="$errors->get('panel_line')" class="mt-2" />
                        </div>
                       <div>
                    <x-input-label for="dig_type" :value="__('Dig Type')" />
                    <select id="dig_type" wire:model="dig_type" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                        <option value="diving">Diving</option>
                        <option value="ndiving">Non-Diving</option>
                        <option value="sportbottom">Sport Bottom</option>
                        <option value="wedge">Wedge</option>
                        <option value="flatbottom">Flat Bottom</option>
                        <option value="other">Other</option>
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
                                    <option value="radius">Radius</option>
                                    <option value="diagonal">Diagonal</option>
                                    <option value="freeform">Free Form</option>
                                    <option value="square">Square</option>
                                </select>
                                <x-input-error :messages="$errors->get('corners')" class="mt-2" />
                            </div>

                            <div>
                                <!-- Radius Sizes -->
                                <div id="radius_sizes" style="display: {{ isset($corners) && $corners === 'radius' ? 'block' : 'none' }};">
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
                                <div id="diagonal_sizes" style="display: {{ isset($corners) && $corners === 'diagonal' ? 'block' : 'none' }};">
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

                                        radiusSizes.style.display = (cornerType === 'radius') ? 'block' : 'none';
                                        diagonalSizes.style.display = (cornerType === 'diagonal') ? 'block' : 'none';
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
                        <option value="bullnoseflex">Bullnose/Flex</option>
                        <option value="cantilever">Cantilever</option>
                    </select>
                    <x-input-error :messages="$errors->get('coping')" class="mt-2" />

                    <p>Brace Options</p>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="deck_support" :value="__('Deck Support')" />
                            <select id="deck_support" wire:model="deck_support" wire:change="$refresh" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="none">No Deck Supports Needed</option>
                                <option value="hpsfods">HPSFODS (00002635) - one piece deck support</option>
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

                    <x-input-label for="auto_cover" :value="__('Auto Cover')" />
                    <select id="auto_cover" wire:model="auto_cover" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                        <option value="no">No</option>
                        <option value="yes">Yes</option>
                    </select>
                    <x-input-error :messages="$errors->get('auto_cover')" class="mt-2" />

                    <div>
                        <x-input-label for="description" :value="__('Description, Notes, or other Comments')" />
                        <textarea id="description" wire:model="description" rows="4" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required></textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>


                    <div>
                        <x-input-label for="attachments" :value="__('Attachments (Optional - select multiple files with ctrl + click, or click and drag if needed)')" />
                        <input id="attachments" wire:model="attachments" type="file" multiple class="mt-1 block w-full" />
                        <div wire:loading wire:target="attachments" class="mt-2 text-sm text-gray-500">Uploading...</div>
                        <x-input-error :messages="$errors->get('attachments.*')" class="mt-2" />
                    </div>

                    <div class="flex items-center gap-4">
                        <x-primary-button wire:loading.attr="disabled">
                            <span wire:loading wire:target="submitRequest" class="mr-2">
                                <svg class="animate-spin -ml-1 h-4 w-4 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </span>
                            {{ __('Submit Request') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

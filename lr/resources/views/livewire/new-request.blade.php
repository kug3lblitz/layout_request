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
                                               <select id="steps.{{ $index }}.material" wire:model.live="steps.{{ $index }}.material" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                                   <option value="">Select Material</option>
                                                   <option value="steel">Steel</option>
                                                   <option value="polymer">Polymer</option>
                                               </select>
                                               <x-input-error :messages="$errors->get('steps.'.$index.'.material')" class="mt-2" />
                                           </div>

                                           <div>
                                               <x-input-label for="steps.{{ $index }}.type" :value="__('Type')" />
                                               <select id="steps.{{ $index }}.type" wire:model.live="steps.{{ $index }}.type" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                                   <option value="">Select Type</option>
                                                   @if(isset($steps[$index]['material']) && $steps[$index]['material'] === 'steel')
                                                       <option value="HSS07980">HSS07980 - Steel Top - 4 Tread - Not Open Pour</option>
                                                       <option value="HSS07988">HSS07988 - Steel Top - 4 Tread - Not Open Pour</option>
                                                       <option value="HSSM40041">HSSM40041 - Full Length 4 Tread - Open Pour Steps</option>
                                                       <option value="HSSM40044">HSSM40044 - Full Length 4 Tread - Open Pour Steps</option>
                                                       <option value="HSSM40045">HSSM40045 - Full Length 4 Tread - Open Pour Steps</option>
                                                       <option value="HSSM40048">HSSM40048 - Full Length 4 Tread - Open Pour Steps</option>
                                                       <option value="HSSM40049">HSSM40049 - Full Length 4 Tread - Open Pour Steps</option>
                                                       <option value="HSSM40050">HSSM40050 - Full Length 4 Tread - Open Pour Steps</option>
                                                       <option value="HSSM40052">HSSM40052 - Full Length 4 Tread - Open Pour Steps</option>
                                                       <option value="HSSM40028">HSSM40028 - Full Length 4 Tread - Open Pour Steps</option>
                                                       <option value="HSSM40031">HSSM40031 - Full Length 4 Tread - Open Pour Steps</option>
                                                       <option value="HSSM40033">HSSM40033 - Full Length 4 Tread - Open Pour Steps</option>
                                                       <option value="HSSM40036">HSSM40036 - Full Length 4 Tread - Open Pour Steps</option>
                                                       <option value="HSSM40037">HSSM40037 - Full Length 4 Tread - Open Pour Steps</option>
                                                       <option value="HSSM40038">HSSM40038 - Full Length 4 Tread - Open Pour Steps</option>
                                                       <option value="HSSM40040">HSSM40040 - Full Length 4 Tread - Open Pour Steps</option>
                                                       <option value="HSSM34362">HSSM34362 - Combo Tanning Ledge With Side Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSM34364">HSSM34364 - Combo Tanning Ledge With Side Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSM34363">HSSM34363 - Combo Tanning Ledge With Side Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSM34365">HSSM34365 - Combo Tanning Ledge With Side Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSM34368">HSSM34368 - Combo Tanning Ledge With Side Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSM34374">HSSM34374 - Combo Tanning Ledge With Side Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSM34375">HSSM34375 - Combo Tanning Ledge With Side Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSM34341">HSSM34341 - Combo Tanning Ledge With Side Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSM34342">HSSM34342 - Combo Tanning Ledge With Side Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSM34347">HSSM34347 - Combo Tanning Ledge With Side Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSM34345">HSSM34345 - Combo Tanning Ledge With Side Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSM34352">HSSM34352 - Combo Tanning Ledge With Side Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSM34349">HSSM34349 - Combo Tanning Ledge With Side Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSM34346">HSSM34346 - Combo Tanning Ledge With Side Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSM36100">HSSM36100 - 5'8" Tanning Ledge With Corner Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSM36098">HSSM36098 - 5'8" Tanning Ledge With Corner Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSM34993">HSSM34993 - 5'8" Tanning Ledge With Corner Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSM34995">HSSM34995 - 5'8" Tanning Ledge With Corner Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSM35012">HSSM35012 - 5'8" Tanning Ledge With Corner Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSM35014">HSSM35014 - 5'8" Tanning Ledge With Corner Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSM35016">HSSM35016 - 5'8" Tanning Ledge With Corner Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSM36097">HSSM36097 - 5'8" Tanning Ledge With Corner Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSM36096">HSSM36096 - 5'8" Tanning Ledge With Corner Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSM34864">HSSM34864 - 5'8" Tanning Ledge With Corner Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSM34592">HSSM34592 - 5'8" Tanning Ledge With Corner Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSM34865">HSSM34865 - 5'8" Tanning Ledge With Corner Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSM34866">HSSM34866 - 5'8" Tanning Ledge With Corner Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSM34868">HSSM34868 - 5'8" Tanning Ledge With Corner Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSF37316">HSSF37316 - Full Length 4 Tread Open Pour Steps</option>
                                                       <option value="HSSF37317">HSSF37317 - Full Length 4 Tread Open Pour Steps</option>
                                                       <option value="HSSF37319">HSSF37319 - Full Length 4 Tread Open Pour Steps</option>
                                                       <option value="HSSF37322">HSSF37322 - Full Length 4 Tread Open Pour Steps</option>
                                                       <option value="HSSF37324">HSSF37324 - Full Length 4 Tread Open Pour Steps</option>
                                                       <option value="HSSF37325">HSSF37325 - Full Length 4 Tread Open Pour Steps</option>
                                                       <option value="HSSF37326">HSSF37326 - Full Length 4 Tread Open Pour Steps</option>
                                                       <option value="HSSF13685">HSSF13685 - Full Length 4 Tread Open Pour Steps</option>
                                                       <option value="HSSF37263">HSSF37263 - Full Length 4 Tread Open Pour Steps</option>
                                                       <option value="HSSF37271">HSSF37271 - Full Length 4 Tread Open Pour Steps</option>
                                                       <option value="HSSF37273">HSSF37273 - Full Length 4 Tread Open Pour Steps</option>
                                                       <option value="HSSF37285">HSSF37285 - Full Length 4 Tread Open Pour Steps</option>
                                                       <option value="HSSF37286">HSSF37286 - Full Length 4 Tread Open Pour Steps</option>
                                                       <option value="HSSF37288">HSSF37288 - Full Length 4 Tread Open Pour Steps</option>
                                                       <option value="HSSF37289">HSSF37289 - Full Length 4 Tread Open Pour Steps</option>
                                                       <option value="HSSF37859">HSSF37859 - 5'8" Tanning Ledge With Corner Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSF37858">HSSF37858 - 5'8" Tanning Ledge With Corner Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSF35242">HSSF35242 - 5'8" Tanning Ledge With Corner Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSF35243">HSSF35243 - 5'8" Tanning Ledge With Corner Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSF35246">HSSF35246 - 5'8" Tanning Ledge With Corner Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSF35247">HSSF35247 - 5'8" Tanning Ledge With Corner Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSF35248">HSSF35248 - 5'8" Tanning Ledge With Corner Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSF37888">HSSF37888 - 5'8" Tanning Ledge With Corner Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSF37882">HSSF37882 - 5'8" Tanning Ledge With Corner Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSF34932">HSSF34932 - 5'8" Tanning Ledge With Corner Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSF34933">HSSF34933 - 5'8" Tanning Ledge With Corner Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSF34934">HSSF34934 - 5'8" Tanning Ledge With Corner Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSF34935">HSSF34935 - 5'8" Tanning Ledge With Corner Steps - Open Pour Ledge & Steps</option>
                                                       <option value="HSSF34936">HSSF34936 - 5'8" Tanning Ledge With Corner Steps - Open Pour Ledge & Steps</option>
                                                       <option value="other_stock">Other Stock Steel Steps - Indicated In Comments</option>

                                                   @elseif(isset($steps[$index]['material']) && $steps[$index]['material'] === 'polymer')
                                                       <option value="hs390">HS390 - 90° Cantilever Radius Step</option>
                                                       <option value="hs609n">HS609N - 2' Radius Corner Step</option>
                                                       <option value="hs609nb">HS609NB - 2' Radius Corner Step Blue</option>
                                                       <option value="hs609ng">HS609NG - 2' Radius Corner Step Gray</option>
                                                   @else
                                                       <option value="hs111n">HS111N - 6' Four Tread Radius Step</option>
                                                       <option value="hs111ng">HS111NG - 6 Four Tread Radius Gray Step</option>
                                                       <option value="hs112n">HS112N - 8' Four Tread Radius Step</option>
                                                       <option value="hs112ng">HS112NG - 8 Four Tread Radius Gray Step</option>
                                                       <option value="hs102n">HS102N 4' Three Tread Straight Step</option>
                                                       <option value="hs105n">HS105N 6' Four Tread Straight Step</option>
                                                       <option value="hs105ng">HS105NG 6 Four Tread Straight Gray Step</option>
                                                       <option value="hs108n">HS108N 8' Four Tread Straight Step</option>
                                                       <option value="hs108ng">HS108NG 8 Four Tread Straight Gray Step</option>
                                                       <option value="hs110n">HS110N 8' Four Tread Straight Twin Seat Step</option>
                                                       <option value="hs110ng">HS110NG 8' Four Tread Straight Twin Seat Gray Step</option>
                                                       <option value="hs113n">HS113N 8' Four Tread Straight Step</option>
                                                       <option value="hs113ng">HS113NG 8' Four Tread Straight Gray Step</option>
                                                       <option value="hs101n">HS101N 4' Cozy Corner Radius Step</option>
                                                       <option value="hs101ng">HS101NG 4' Cozy Corner Radius Gray Step</option>
                                                   @endif
                                               </select>
                                               <x-input-error :messages="$errors->get('steps.'.$index.'.type')" class="mt-2" />
                                           </div>

                                           <div>
                                               <x-input-label for="steps.{{ $index }}.primary_location" :value="__('Location')" />
                                               <select id="steps.{{ $index }}.primary_location" wire:model="steps.{{ $index }}.primary_location" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                                   <option value="designer_choice">Designer's Choice</option>
                                                   <option value="shallow_end">Shallow End</option>
                                                   <option value="deep_end">Deep End</option>
                                                   <option value="center">Center</option>
                                               </select>
                                               <x-input-error :messages="$errors->get('steps.'.$index.'.primary_location')" class="mt-2" />
                                           </div>

                                           <div>
                                               <x-input-label for="steps.{{ $index }}.secondary_location" :value="__('Alignment')" />
                                               <select id="steps.{{ $index }}.secondary_location" wire:model="steps.{{ $index }}.secondary_location" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                                   <option value="designer_choice">Designer's Choice</option>
                                                   <option value="left_corner">Left Corner</option>
                                                   <option value="right_corner">Right Corner</option>
                                                   <option value="center">Center</option>
                                                   <option value="left_side">Left Side</option>
                                                   <option value="right_side">Right Side</option>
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

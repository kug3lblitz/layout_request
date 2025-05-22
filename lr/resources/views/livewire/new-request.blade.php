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
                        <x-input-error :messages="$errors->get('pool_type')" class="mt-2" />
                    </div>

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

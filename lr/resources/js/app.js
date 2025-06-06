import './bootstrap';
import './echo-debug';

// Only initialize Livewire if it hasn't been initialized yet
if (!window.Livewire) {
    try {
        import('../../vendor/livewire/livewire/dist/livewire.esm').then(module => {
            const { Livewire } = module;
            Livewire.start();
            console.log('Livewire initialized');
        });
    } catch (e) {
        console.error('Error initializing Livewire:', e);
    }
}

console.log('Laravel Echo has been loaded and is ready to receive broadcasts');
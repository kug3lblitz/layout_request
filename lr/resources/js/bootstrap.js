/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allows your team to easily build robust real-time web applications.
 */

import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

import Echo from 'laravel-echo';
import io from 'socket.io-client';

window.io = io;

window.Echo = new Echo({
    broadcaster: 'socket.io',
    host: window.location.hostname + ':' + import.meta.env.VITE_ECHO_SERVER_PORT,
    transports: ['websocket', 'polling'],
    namespace: ''
});

// Debug Echo listeners
document.addEventListener('DOMContentLoaded', function() {
    console.log('Setting up Echo debug listeners');
    
    // Get the layout request ID from the URL or data attribute
    let requestId = null;
    
    // Try to get the ID from the URL (e.g., /requests/123)
    const urlMatch = window.location.pathname.match(/\/requests\/(\d+)/);
    if (urlMatch && urlMatch[1]) {
        requestId = urlMatch[1];
    }
    
    // If not found in URL, try to get from data attribute
    if (!requestId) {
        const requestElement = document.querySelector('[data-request-id]');
        if (requestElement) {
            requestId = requestElement.getAttribute('data-request-id');
        }
    }
    
    // Listen to layout request channel if we have an ID
    if (requestId) {
        try {
            const redisPrefix = 'layoutrequestservice_database_';
            const channelName = `${redisPrefix}layout-request.${requestId}`;
            console.log(`Subscribing to channel: ${channelName}`);
            
            window.Echo.channel(channelName)
                .listen('.comment.added', (e) => {
                    console.log(`Echo event received on ${channelName}:`, e);
                    document.dispatchEvent(new CustomEvent('echo-comment-received', { 
                        detail: { comment: e }
                    }));
                });
                
            console.log('Echo channel subscription successful');
        } catch (error) {
            console.error('Echo channel error:', error);
        }
    } else {
        console.log('No layout request ID found, skipping Echo subscription');
    }
    
    // Listen for connection status
    window.addEventListener('echo-connection-error', () => {
        console.error('Echo connection error!');
    });
});
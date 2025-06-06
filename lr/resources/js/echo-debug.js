/**
 * Echo Debug Script
 * This script helps debug Laravel Echo WebSocket connections
 */

// Wait for Echo to be initialized
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        if (window.Echo) {
            console.log('Echo Debug: Echo is available');
            setupEchoDebugging();
        } else {
            console.error('Echo Debug: Echo is not available after timeout');
        }
    }, 1000);
});

function setupEchoDebugging() {
    // Debug Echo connection status
    const echoConnector = window.Echo.connector;
    
    if (echoConnector && echoConnector.socket) {
        console.log('Echo Debug: Socket.io detected');
        
        // Log connection events
        echoConnector.socket.on('connect', () => {
            console.log('Echo Debug: Socket CONNECTED', echoConnector.socket.id);
            document.dispatchEvent(new CustomEvent('echo-connected'));
        });
        
        echoConnector.socket.on('disconnect', () => {
            console.log('Echo Debug: Socket DISCONNECTED');
            document.dispatchEvent(new CustomEvent('echo-disconnected'));
        });
        
        echoConnector.socket.on('connect_error', (error) => {
            console.error('Echo Debug: Connection ERROR', error);
            document.dispatchEvent(new CustomEvent('echo-connection-error', { detail: { error } }));
        });

        if (echoConnector.socket.connected) {
            console.log('Echo Debug: Socket is already connected', echoConnector.socket.id);
        } else {
            console.log('Echo Debug: Socket is not connected');
        }
    } else {
        console.error('Echo Debug: Socket.io not properly initialized');
    }

    // Test public channel subscription
    for (let i = 1; i <= 5; i++) {
        subscribeToChannel(`layout-request.${i}`);
    }

    function subscribeToChannel(channelName) {
        try {
            console.log(`Echo Debug: Attempting to subscribe to channel ${channelName}`);
            
            const channel = window.Echo.channel(channelName);
            
            channel.listen('.comment.added', (e) => {
                console.log(`Echo Debug: Event received on ${channelName}`, e);
                document.dispatchEvent(new CustomEvent('echo-comment-received', { 
                    detail: { 
                        channel: channelName,
                        comment: e 
                    }
                }));
                
                // Add visual feedback
                const notification = document.createElement('div');
                notification.textContent = `New comment received on ${channelName}`;
                notification.style.position = 'fixed';
                notification.style.bottom = '20px';
                notification.style.right = '20px';
                notification.style.backgroundColor = '#3b82f6';
                notification.style.color = 'white';
                notification.style.padding = '10px 20px';
                notification.style.borderRadius = '4px';
                notification.style.zIndex = '9999';
                document.body.appendChild(notification);
                
                setTimeout(() => {
                    notification.style.transition = 'opacity 0.5s';
                    notification.style.opacity = '0';
                    setTimeout(() => {
                        document.body.removeChild(notification);
                    }, 500);
                }, 3000);
            });
            
            console.log(`Echo Debug: Successfully subscribed to ${channelName}`);
            
            // Store subscription in window for debugging
            window.echoDebugSubscriptions = window.echoDebugSubscriptions || {};
            window.echoDebugSubscriptions[channelName] = channel;
            
            return channel;
        } catch (error) {
            console.error(`Echo Debug: Error subscribing to ${channelName}`, error);
            return null;
        }
    }
    
    // Add a global helper
    window.echoDebug = {
        subscribeToChannel: subscribeToChannel,
        getStatus: function() {
            if (!window.Echo) return { status: 'Echo not found' };
            
            const connector = window.Echo.connector;
            if (!connector || !connector.socket) {
                return { status: 'Socket not initialized' };
            }
            
            return {
                status: connector.socket.connected ? 'connected' : 'disconnected',
                socketId: connector.socket.id,
                subscriptions: Object.keys(window.echoDebugSubscriptions || {})
            };
        },
        testBroadcast: function(channelName, eventName, data) {
            console.log(`Echo Debug: Dispatching test event on ${channelName} (${eventName})`, data);
            document.dispatchEvent(new CustomEvent('echo-test-broadcast', { 
                detail: { channel: channelName, event: eventName, data }
            }));
        }
    };
    
    console.log('Echo Debug: Debugging tools enabled. Use window.echoDebug to access debug methods');
}
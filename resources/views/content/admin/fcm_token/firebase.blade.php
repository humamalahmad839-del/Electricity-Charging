<script type="module">
    import {
        initializeApp
    } from "https://www.gstatic.com/firebasejs/10.7.0/firebase-app.js";
    import {
        getMessaging,
        getToken,
        onMessage
    } from "https://www.gstatic.com/firebasejs/10.7.0/firebase-messaging.js";

    const firebaseConfig = {
        apiKey: "AIzaSyDhGRF8pxxO6dkpyXXeNo4IB8gpOmpnCwk",
        authDomain: "humam-app-dd159.firebaseapp.com",
        projectId: "humam-app-dd159",
        storageBucket: "humam-app-dd159.firebasestorage.app",
        messagingSenderId: "297063194712",
        appId: "1:297063194712:web:dce05e3eec8bb0a135aa2d",
        measurementId: "G-3CNK4F662X"
    };

    const app = initializeApp(firebaseConfig);
    const messaging = getMessaging(app);

    Notification.requestPermission().then(permission => {
        if (permission === 'granted') {
            console.log('indise')
            getToken(messaging, {
                vapidKey: "BJR7P-A4vtGPu8NA3mKFs_Rfk8m8nJ-mykTsL_wYvEy8U9YYcDjPXiFtdSC8Y8MjWi4UHW6MZqKaK7jY0t64xyU"
            }).then(token => {
                console.log('FCM Token:', token);

                fetch('/fcm/register-token', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json', // 🔥 IMPORTANT
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content')
                        },
                        body: JSON.stringify({
                            token
                        })
                    })
                    .then(async res => {
                        const text = await res.text(); // see raw response
                        console.log('RAW RESPONSE:', text);
                        return JSON.parse(text);
                    })
                    .then(data => console.log('OK:', data))
                    .catch(err => console.error('ERROR:', err));

            });
        } else {
            console.log('Permission not granted for notifications');
        }
    });

    // Foreground handler
    onMessage(messaging, payload => {
        console.log('FCM Foreground:', payload);

        // ✅ عرض notification في foreground
        if (Notification.permission === 'granted') {
            new Notification(payload.notification.title, {
                body: payload.notification.body,
                icon: '/logo.png'
            });
        }

        // (اختياري) event
        window.dispatchEvent(new CustomEvent('fcm-message', {
            detail: payload
        }));
    });

    // Foreground handler
    // onMessage(messaging, payload => {
    //     console.log('FCM Foreground:', payload);

    //     if (Notification.permission === 'granted') {
    //         // استخدام الـ Service Worker لعرض الإشعار بشكل مضمون
    //         navigator.serviceWorker.ready.then(registration => {
    //             registration.showNotification(payload.notification.title, {
    //                 body: payload.notification.body,
    //                 icon: '/logo.png' // تأكد من وجود الصورة أو احذف هذا السطر
    //             });
    //         });
    //     }

    //     window.dispatchEvent(new CustomEvent('fcm-message', {
    //         detail: payload
    //     }));
    // });





    navigator.serviceWorker.register('/firebase-messaging-sw.js')
        .then(registration => {
            console.log('SW registered');
        })
        .catch(err => console.error('SW failed', err));
</script>

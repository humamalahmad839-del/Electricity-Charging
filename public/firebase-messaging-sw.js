importScripts('https://www.gstatic.com/firebasejs/10.7.0/firebase-app-compat.js');
importScripts('https://www.gstatic.com/firebasejs/10.7.0/firebase-messaging-compat.js');


firebase.initializeApp({
  apiKey: "AIzaSyDhGRF8pxxO6dkpyXXeNo4IB8gpOmpnCwk",
  authDomain: "humam-app-dd159.firebaseapp.com",
  projectId: "humam-app-dd159",
  storageBucket: "humam-app-dd159.firebasestorage.app",
  messagingSenderId: "297063194712",
  appId: "1:297063194712:web:dce05e3eec8bb0a135aa2d",
  measurementId: "G-3CNK4F662X"
});


const messaging = firebase.messaging();


messaging.onBackgroundMessage(payload => {
    self.registration.showNotification(payload.notification.title, {
        body: payload.notification.body,
       
    });
}); 
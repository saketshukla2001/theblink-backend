importScripts('https://www.gstatic.com/firebasejs/8.3.2/firebase-app.js');
importScripts('https://www.gstatic.com/firebasejs/8.3.2/firebase-messaging.js');
importScripts('https://www.gstatic.com/firebasejs/8.3.2/firebase-auth.js');

firebase.initializeApp({
    apiKey: "AIzaSyCyeeIkB04LlA2EZM3LeZia2Mnm2spo7mY",
    authDomain: "thekbclick-e2367.firebaseapp.com",
    projectId: "thekbclick-e2367",
    storageBucket: "thekbclick-e2367.firebasestorage.app",
    messagingSenderId: "1041852758720",
    appId: "1:1041852758720:web:39e3d440dc68ce89d48b25",
    measurementId: "G-CLC39VQ99P"
});

const messaging = firebase.messaging();
messaging.setBackgroundMessageHandler(function(payload) {
    return self.registration.showNotification(payload.data.title, {
        body: payload.data.body || '',
        icon: payload.data.icon || ''
    });
});
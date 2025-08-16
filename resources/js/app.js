import './bootstrap';



window.Echo.channel('test-channel')
    .listen('.test-event', (e) => {
        console.log("Reçu :", e);
});

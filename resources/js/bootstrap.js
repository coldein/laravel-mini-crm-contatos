import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'reverb',

    key: import.meta.env.VITE_REVERB_APP_KEY,

    wsHost: import.meta.env.VITE_REVERB_HOST,
    wsPort: import.meta.env.VITE_REVERB_PORT,

    forceTLS: false,
    enabledTransports: ['ws'],
});

const contactId = window.location.pathname.split('/').pop();
const prompt = document.getElementById('prompt');
const output = document.getElementById('output');

window.Echo.channel(`contacts.${contactId}`)
    .subscribed(() => {
        prompt.innerHTML = `<span style="color: green">Conectado ao canal</span>`;
    })
    .listen('.ContactScoreProcessed', (e) => {

        const payload = e;

        console.log(payload);

        prompt.innerHTML = `
            <h3>Score processado</h3><br>
            <pre>${JSON.stringify(payload, null, 2)}</pre>
        `
    });
// AI Chatbot Widget Script
(function() {
    const apiKey = new URLSearchParams(document.currentScript.src.split('?')[1]).get('api_key');
    
    if (!apiKey) {
        console.warn('Chatbot: API key not provided');
        return;
    }

    const widgetHTML = `
        <div id="ai-chatbot-widget" style="position: fixed; bottom: 20px; right: 20px; width: 380px; height: 500px; background: #fff; border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,.15); z-index: 9999; display: flex; flex-direction: column; font-family: Arial, sans-serif;">
            <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 18px; border-radius: 12px 12px 0 0; display: flex; justify-content: space-between; align-items: center;">
                <span style="font-weight: bold; font-size: 16px;">AI Assistant</span>
                <button id="close-chatbot" style="background: none; border: none; color: white; font-size: 20px; cursor: pointer;">&times;</button>
            </div>
            <div id="chatbot-messages" style="flex: 1; overflow-y: auto; padding: 16px; background: #f9fafb;"></div>
            <div style="padding: 12px; border-top: 1px solid #e5e7eb; display: flex; gap: 8px;">
                <input id="chatbot-input" type="text" placeholder="Type a message..." style="flex: 1; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;">
                <button id="chatbot-send" style="background: #667eea; color: white; border: none; padding: 10px 16px; border-radius: 8px; cursor: pointer; font-weight: bold;">Send</button>
            </div>
        </div>
    `;

    document.addEventListener('DOMContentLoaded', function() {
        const body = document.body;
        body.insertAdjacentHTML('beforeend', widgetHTML);

        const messagesDiv = document.getElementById('chatbot-messages');
        const input = document.getElementById('chatbot-input');
        const sendBtn = document.getElementById('chatbot-send');
        const closeBtn = document.getElementById('close-chatbot');

        function addMessage(text, sender = 'user') {
            const msgDiv = document.createElement('div');
            msgDiv.style.cssText = `margin-bottom: 12px; display: flex; ${sender === 'user' ? 'justify-content: flex-end;' : ''}`;
            msgDiv.innerHTML = `
                <div style="background: ${sender === 'user' ? '#667eea' : '#e5e7eb'}; color: ${sender === 'user' ? '#fff' : '#333'}; padding: 10px 14px; border-radius: 12px; max-width: 70%; word-wrap: break-word; font-size: 14px;">
                    ${text}
                </div>
            `;
            messagesDiv.appendChild(msgDiv);
            messagesDiv.scrollTop = messagesDiv.scrollHeight;
        }

        function sendMessage() {
            const text = input.value.trim();
            if (!text) return;

            addMessage(text, 'user');
            input.value = '';

            fetch('/api/chat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ api_key: apiKey, message: text })
            })
            .then(res => res.json())
            .then(data => {
                if (data.response) {
                    addMessage(data.response, 'bot');
                } else if (data.error) {
                    addMessage('Error: ' + data.error, 'bot');
                }
            })
            .catch(err => {
                addMessage('Connection error. Please try again.', 'bot');
                console.error('Chat error:', err);
            });
        }

        sendBtn.addEventListener('click', sendMessage);
        input.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') sendMessage();
        });

        closeBtn.addEventListener('click', () => {
            document.getElementById('ai-chatbot-widget').remove();
        });

        addMessage('Hi! How can I assist you today?', 'bot');
    });
})();

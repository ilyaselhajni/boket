<script>
document.addEventListener('DOMContentLoaded', function() {
    // Chat Widget Functionality
    const chatTrigger = document.getElementById('chatTrigger');
    const chatWindow = document.getElementById('chatWindow');
    const chatClose = document.getElementById('chatClose');
    const chatMessages = document.getElementById('chatMessages');
    const chatInput = document.getElementById('chatInput');
    const chatSendBtn = document.getElementById('chatSendBtn');
    const chatNotification = document.getElementById('chatNotification');
    const quickActionBtns = document.querySelectorAll('.quick-action-btn');

    let isTyping = false;

    // Toggle chat window
    if (chatTrigger) {
        chatTrigger.addEventListener('click', function() {
            chatWindow.classList.add('active');
            chatNotification.style.display = 'none';
            chatInput.focus();
        });
    }

    if (chatClose) {
        chatClose.addEventListener('click', function() {
            chatWindow.classList.remove('active');
        });
    }

    // Auto-resize textarea
    if (chatInput) {
        chatInput.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 100) + 'px';
        });
    }

    // Send message function
    function sendMessage(message) {
        if (!message.trim()) return;

        // Add user message
        const userMessage = createMessageElement(message, 'user');
        chatMessages.appendChild(userMessage);
        
        // Clear input
        chatInput.value = '';
        chatInput.style.height = 'auto';
        
        // Scroll to bottom
        scrollToBottom();
        
        // Show typing indicator
        showTypingIndicator();
        
        // Simulate owner response
        setTimeout(() => {
            hideTypingIndicator();
            const responses = [
                "Thanks for your interest! I'd be happy to help you with that.",
                "Absolutely! Let me get back to you with more details.",
                "Great question! The property has many wonderful features.",
                "I can definitely arrange that for you. When would work best?",
                "Perfect! I'll send you more information right away.",
                "That's a great question! Let me provide you with all the details.",
                "I'd love to show you around the property. Are you available this week?",
                "The property is in excellent condition and has amazing amenities.",
                "I can send you a virtual tour link if you'd like to see more.",
                "Feel free to ask me anything about the neighborhood and local amenities."
            ];
            const randomResponse = responses[Math.floor(Math.random() * responses.length)];
            const ownerMessage = createMessageElement(randomResponse, 'owner');
            chatMessages.appendChild(ownerMessage);
            scrollToBottom();
        }, 1500 + Math.random() * 1000);
    }

    // Create message element
    function createMessageElement(message, sender) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `chat-message ${sender}`;
        
        const now = new Date();
        const timeString = now.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
        
        messageDiv.innerHTML = `
            <div class="message-bubble">${message}</div>
            <div class="message-time">Just now</div>
        `;
        
        return messageDiv;
    }

    // Typing indicator
    function showTypingIndicator() {
        if (isTyping) return;
        isTyping = true;
        
        const typingDiv = document.createElement('div');
        typingDiv.className = 'typing-indicator';
        typingDiv.id = 'typingIndicator';
        typingDiv.innerHTML = `
            <div class="typing-dots">
                <div class="typing-dot"></div>
                <div class="typing-dot"></div>
                <div class="typing-dot"></div>
            </div>
        `;
        
        chatMessages.appendChild(typingDiv);
        scrollToBottom();
    }

    function hideTypingIndicator() {
        const typingIndicator = document.getElementById('typingIndicator');
        if (typingIndicator) {
            typingIndicator.remove();
        }
        isTyping = false;
    }

    // Scroll to bottom
    function scrollToBottom() {
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    // Send button click
    if (chatSendBtn) {
        chatSendBtn.addEventListener('click', function() {
            sendMessage(chatInput.value);
        });
    }

    // Enter key to send
    if (chatInput) {
        chatInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage(chatInput.value);
            }
        });
    }

    // Quick action buttons
    quickActionBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const message = this.getAttribute('data-message');
            sendMessage(message);
            
            // Hide quick actions after first use
            const quickActions = document.querySelector('.chat-quick-actions');
            if (quickActions) {
                quickActions.style.display = 'none';
            }
        });
    });

    // Close chat when clicking outside
    document.addEventListener('click', function(e) {
        if (chatWindow && chatWindow.classList.contains('active')) {
            if (!chatWindow.contains(e.target) && !chatTrigger.contains(e.target)) {
                chatWindow.classList.remove('active');
            }
        }
    });

    // Prevent chat window clicks from closing the chat
    if (chatWindow) {
        chatWindow.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    }
});
</script>

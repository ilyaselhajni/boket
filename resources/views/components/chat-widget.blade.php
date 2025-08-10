<!-- Chat Widget Component -->
<style>
    /* Chat Widget */
    .chat-widget {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 1000;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    .chat-trigger {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        border-radius: 50%;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 25px rgba(251, 191, 36, 0.4);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
    }

    .chat-trigger:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 35px rgba(251, 191, 36, 0.5);
    }

    .chat-trigger svg {
        width: 24px;
        height: 24px;
        color: white;
    }

    .chat-notification {
        position: absolute;
        top: -5px;
        right: -5px;
        width: 20px;
        height: 20px;
        background: #ef4444;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 600;
        color: white;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }

    .chat-window {
        position: absolute;
        bottom: 80px;
        right: 0;
        width: 350px;
        height: 500px;
        background: rgba(0, 0, 0, 0.45);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 25px 80px rgba(0, 0, 0, 0.4);
        display: none;
        flex-direction: column;
        overflow: hidden;
    }

    .chat-window.active {
        display: flex;
    }

    .chat-header {
        padding: 20px;
        background: rgba(0, 0, 0, 0.3);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .chat-header-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .chat-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        font-size: 16px;
    }

    .chat-user-info h4 {
        color: white;
        font-size: 16px;
        font-weight: 600;
        margin: 0;
    }

    .chat-user-info p {
        color: rgba(255, 255, 255, 0.7);
        font-size: 12px;
        margin: 2px 0 0 0;
    }

    .chat-close {
        background: none;
        border: none;
        color: rgba(255, 255, 255, 0.7);
        cursor: pointer;
        padding: 5px;
        border-radius: 50%;
        transition: all 0.3s ease;
    }

    .chat-close:hover {
        background: rgba(255, 255, 255, 0.1);
        color: white;
    }

    .chat-messages {
        flex: 1;
        padding: 20px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .chat-message {
        display: flex;
        flex-direction: column;
        max-width: 80%;
    }

    .chat-message.owner {
        align-self: flex-start;
    }

    .chat-message.user {
        align-self: flex-end;
    }

    .message-bubble {
        padding: 12px 16px;
        border-radius: 18px;
        font-size: 14px;
        line-height: 1.4;
        word-wrap: break-word;
    }

    .chat-message.owner .message-bubble {
        background: rgba(255, 255, 255, 0.1);
        color: white;
        border-bottom-left-radius: 6px;
    }

    .chat-message.user .message-bubble {
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        color: white;
        border-bottom-right-radius: 6px;
    }

    .message-time {
        font-size: 11px;
        color: rgba(255, 255, 255, 0.5);
        margin-top: 4px;
        padding: 0 4px;
    }

    .chat-message.owner .message-time {
        align-self: flex-start;
    }

    .chat-message.user .message-time {
        align-self: flex-end;
    }

    .chat-input-area {
        padding: 20px;
        background: rgba(0, 0, 0, 0.3);
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .chat-input-container {
        display: flex;
        gap: 10px;
        align-items: flex-end;
    }

    .chat-input {
        flex: 1;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 20px;
        padding: 12px 16px;
        color: white;
        font-size: 14px;
        resize: none;
        outline: none;
        transition: all 0.3s ease;
        max-height: 100px;
        min-height: 40px;
    }

    .chat-input:focus {
        border-color: #fbbf24;
        box-shadow: 0 0 0 2px rgba(251, 191, 36, 0.2);
    }

    .chat-input::placeholder {
        color: rgba(255, 255, 255, 0.5);
    }

    .chat-send-btn {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        border: none;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .chat-send-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 15px rgba(251, 191, 36, 0.4);
    }

    .chat-send-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
    }

    .chat-send-btn svg {
        width: 18px;
        height: 18px;
        color: white;
    }

    .typing-indicator {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 12px 16px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 18px;
        border-bottom-left-radius: 6px;
        max-width: 80px;
        align-self: flex-start;
    }

    .typing-dots {
        display: flex;
        gap: 3px;
    }

    .typing-dot {
        width: 6px;
        height: 6px;
        background: rgba(255, 255, 255, 0.6);
        border-radius: 50%;
        animation: typing 1.4s infinite ease-in-out;
    }

    .typing-dot:nth-child(1) { animation-delay: 0s; }
    .typing-dot:nth-child(2) { animation-delay: 0.2s; }
    .typing-dot:nth-child(3) { animation-delay: 0.4s; }

    @keyframes typing {
        0%, 60%, 100% { transform: translateY(0); opacity: 0.4; }
        30% { transform: translateY(-10px); opacity: 1; }
    }

    .chat-quick-actions {
        display: flex;
        gap: 8px;
        margin-bottom: 15px;
        flex-wrap: wrap;
    }

    .quick-action-btn {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
        padding: 8px 12px;
        border-radius: 16px;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .quick-action-btn:hover {
        background: rgba(255, 255, 255, 0.2);
        border-color: #fbbf24;
    }

    /* Enhanced Mobile Responsive Design */
    @media (max-width: 1024px) {
        .chat-window {
            width: 380px;
            height: 520px;
        }
    }

    @media (max-width: 768px) {
        .chat-window {
            width: calc(100vw - 32px);
            height: calc(100vh - 120px);
            bottom: 80px;
            right: 16px;
            left: 16px;
            border-radius: 16px;
        }

        .chat-trigger {
            width: 56px;
            height: 56px;
            bottom: 16px;
            right: 16px;
        }

        .chat-header {
            padding: 16px;
        }

        .chat-messages {
            padding: 16px;
        }

        .chat-input-area {
            padding: 16px;
        }

        .message-bubble {
            font-size: 15px;
            padding: 10px 14px;
        }
    }

    @media (max-width: 480px) {
        .chat-window {
            width: calc(100vw - 24px);
            height: calc(100vh - 100px);
            bottom: 70px;
            right: 12px;
            left: 12px;
            border-radius: 12px;
        }

        .chat-trigger {
            width: 52px;
            height: 52px;
            bottom: 12px;
            right: 12px;
        }

        .chat-header {
            padding: 12px;
        }

        .chat-messages {
            padding: 12px;
            gap: 12px;
        }

        .chat-input-area {
            padding: 12px;
        }

        .message-bubble {
            font-size: 14px;
            padding: 8px 12px;
        }

        .chat-avatar {
            width: 36px;
            height: 36px;
            font-size: 14px;
        }

        .chat-user-info h4 {
            font-size: 15px;
        }

        .chat-user-info p {
            font-size: 11px;
        }
    }

    @media (max-width: 360px) {
        .chat-window {
            width: calc(100vw - 16px);
            height: calc(100vh - 80px);
            bottom: 60px;
            right: 8px;
            left: 8px;
        }

        .chat-trigger {
            width: 48px;
            height: 48px;
            bottom: 8px;
            right: 8px;
        }
    }
</style>

<div class="chat-widget">
    <button class="chat-trigger" id="chatTrigger">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
        </svg>
        <div class="chat-notification" id="chatNotification">1</div>
    </button>
    
    <div class="chat-window" id="chatWindow">
        <div class="chat-header">
            <div class="chat-header-info">
                <div class="chat-avatar">{{ $owner ?? 'JD' }}</div>
                <div class="chat-user-info">
                    <h4>{{ $ownerName ?? 'John Doe' }}</h4>
                    <p>{{ $ownerRole ?? 'Property Owner' }} • Online</p>
                </div>
            </div>
            <button class="chat-close" id="chatClose">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>
        
        <div class="chat-messages" id="chatMessages">
            <div class="chat-quick-actions">
                <button class="quick-action-btn" data-message="I'm interested in this property">I'm interested</button>
                <button class="quick-action-btn" data-message="Can we schedule a viewing?">Schedule viewing</button>
                <button class="quick-action-btn" data-message="What's the price?">Ask price</button>
            </div>
            
            <div class="chat-message owner">
                <div class="message-bubble">
                    {{ $welcomeMessage ?? "Hi! I'm John, the owner of this beautiful property. I'd be happy to answer any questions you have about the house or help you schedule a viewing. How can I assist you today?" }}
                </div>
                <div class="message-time">2 min ago</div>
            </div>
        </div>
        
        <div class="chat-input-area">
            <div class="chat-input-container">
                <textarea class="chat-input" id="chatInput" placeholder="Type your message..." rows="1"></textarea>
                <button class="chat-send-btn" id="chatSendBtn">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="22" y1="2" x2="11" y2="13"></line>
                        <polygon points="22,2 15,22 11,13 2,9"></polygon>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</div>

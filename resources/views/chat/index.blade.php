@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 800px; margin: 32px auto;">
    <div style="background: white; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow: hidden;">
        <!-- Шапка чата -->
        <div style="padding: 16px 20px; background: #0A0A0A; color: white;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h2 style="font-size: 18px; margin-bottom: 4px;">Чат</h2>
                    <p style="font-size: 14px; opacity: 0.8;">
                        Заказ №{{ $order->order_number }}
                        @if($order->items->first())
                            · {{ $order->items->first()->product->name }}
                        @endif
                    </p>
                </div>
                <div style="text-align: right;">
                    <p style="font-size: 14px;">Собеседник: <strong>{{ $otherUser->name }}</strong></p>
                    <a href="{{ route('orders.show', $order) }}" style="color: #C8312B; font-size: 12px;">← Вернуться к заказу</a>
                </div>
            </div>
        </div>
        
        <!-- Область сообщений -->
        <div id="chatMessages" style="height: 400px; overflow-y: auto; padding: 20px; background: #F8F8F8;">
            @foreach($messages as $msg)
                <div class="message {{ $msg->from_user_id == Auth::id() ? 'message-out' : 'message-in' }}" data-id="{{ $msg->id }}">
                    <div class="message-bubble">
                        <div class="message-text">{{ $msg->message }}</div>
                        <div class="message-time">{{ $msg->created_at->format('H:i') }}</div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Форма отправки сообщения -->
        <div style="padding: 16px 20px; border-top: 1px solid #EAEAEA; background: white;">
            <div style="display: flex; gap: 12px;">
                <textarea id="messageInput" rows="2" placeholder="Введите сообщение..." 
                          style="flex: 1; padding: 12px; border: 1px solid #EAEAEA; border-radius: 8px; resize: none; font-family: inherit;"></textarea>
                <button id="sendBtn" class="btn-primary" style="padding: 12px 24px; border-radius: 8px;">Отправить</button>
            </div>
        </div>
    </div>
</div>

<style>
    .message {
        display: flex;
        margin-bottom: 16px;
    }
    .message-in {
        justify-content: flex-start;
    }
    .message-out {
        justify-content: flex-end;
    }
    .message-bubble {
        max-width: 70%;
        padding: 10px 14px;
        border-radius: 18px;
        position: relative;
    }
    .message-in .message-bubble {
        background: #E4E6EB;
        color: #0A0A0A;
    }
    .message-out .message-bubble {
        background: #C8312B;
        color: white;
    }
    .message-text {
        font-size: 14px;
        word-wrap: break-word;
    }
    .message-time {
        font-size: 10px;
        margin-top: 4px;
        opacity: 0.7;
        text-align: right;
    }
    .message-out .message-time {
        color: rgba(255,255,255,0.8);
    }
</style>

<script>
    const csrfToken = '{{ csrf_token() }}';
    const orderId = {{ $order->id }};
    const chatMessages = document.getElementById('chatMessages');
    const messageInput = document.getElementById('messageInput');
    const sendBtn = document.getElementById('sendBtn');
    
    // Скролл вниз
    function scrollToBottom() {
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
    
    // Отправка сообщения
    function sendMessage() {
        const message = messageInput.value.trim();
        if (!message) return;
        
        fetch(`/chat/${orderId}/send`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ message: message })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Добавляем сообщение в чат
                addMessageToChat({
                    id: data.message.id,
                    from_user_name: '{{ Auth::user()->name }}',
                    message: message,
                    created_at: data.message.created_at,
                    is_mine: true
                });
                messageInput.value = '';
                scrollToBottom();
            }
        });
    }
    
    // Добавление сообщения в чат
    function addMessageToChat(msg) {
        const messageDiv = document.createElement('div');
        messageDiv.className = msg.is_mine ? 'message message-out' : 'message message-in';
        messageDiv.innerHTML = `
            <div class="message-bubble">
                <div class="message-text">${escapeHtml(msg.message)}</div>
                <div class="message-time">${msg.created_at}</div>
            </div>
        `;
        chatMessages.appendChild(messageDiv);
    }
    
    // Загрузка новых сообщений
    function loadMessages() {
        fetch(`/chat/${orderId}/messages`)
            .then(response => response.json())
            .then(data => {
                const currentMessages = chatMessages.querySelectorAll('.message');
                if (data.messages.length !== currentMessages.length) {
                    chatMessages.innerHTML = '';
                    data.messages.forEach(msg => {
                        addMessageToChat(msg);
                    });
                    scrollToBottom();
                }
            });
    }
    
    // Экранирование HTML
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    // События
    sendBtn.addEventListener('click', sendMessage);
    messageInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    });
    
    // Загружаем сообщения каждые 3 секунды
    setInterval(loadMessages, 3000);
    
    // Скролл вниз при загрузке
    scrollToBottom();
</script>
@endsection
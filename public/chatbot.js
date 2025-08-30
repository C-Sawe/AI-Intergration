document.addEventListener("DOMContentLoaded", async () => {
    const launcher = document.getElementById("chatbot-launcher");
    const widget = document.getElementById("chatbot-widget");
    const closeBtn = document.getElementById("chatbot-close");
    const messagesContainer = document.getElementById("chatbot-messages");
    const inputField = document.getElementById("chatbot-input");
    const sendButton = document.getElementById("chatbot-send");

    // Restore chat history from session (backend API call)
    async function loadHistory() {
        try {
            const res = await fetch("/chatbot/history");
            const data = await res.json();
            if (data.history) {
                data.history.forEach(chat => {
                    addMessage(chat.user, "user");
                    addMessage(chat.bot, "bot");
                });
            }
        } catch {}
    }

    function addMessage(text, sender) {
        const div = document.createElement("div");
        div.style.margin = "5px";
        div.style.padding = "6px 8px";
        div.style.borderRadius = "8px";

        if (sender === "user") {
            div.style.textAlign = "right";
            div.style.background = "#dcfce7";
        } else {
            div.style.textAlign = "left";
            div.style.background = "#f3f4f6";
        }

        div.textContent = text;
        messagesContainer.appendChild(div);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    launcher.addEventListener("click", () => {
        widget.style.display = "flex";
        launcher.style.display = "none";
    });

    closeBtn.addEventListener("click", () => {
        widget.style.display = "none";
        launcher.style.display = "flex";
    });


   async function sendMessage() {
        const userMessage = inputField.value.trim();
        if (!userMessage) return;
        addMessage(userMessage, "user");
        inputField.value = "";

        try {
            const response = await fetch("/chatbot/send", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ message: userMessage })
            });

            const data = await response.json();
            addMessage(data.reply, "bot");
        } catch (err) {
            addMessage("⚠️ Error connecting to chatbot.", "bot");
        }
    }

    sendButton.addEventListener("click", sendMessage);
    inputField.addEventListener("keypress", (e) => {
        if (e.key === "Enter") sendMessage();
    });




    // Load old history when page loads
    loadHistory();
});

let lastID = 0;

// SEND A MESSAGE
document.getElementById("chatForm").addEventListener("submit", async (e) => {
    e.preventDefault();

    const msg = document.getElementById("msg").value.trim();
    if (msg === "") return;

    await fetch("chat_backend.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "action=post&message=" + encodeURIComponent(msg)
    });

    document.getElementById("msg").value = "";
});


// FETCH NEW MESSAGES
async function fetchMessages() {
    try {
        const res = await fetch("chat_backend.php?action=fetch&since=" + lastID);
        const data = await res.json();

        if (!data.messages) return;

        const chatWindow = document.getElementById("chatWindow");

        data.messages.forEach(msg => {
            lastID = msg.id;

            const div = document.createElement("div");
            div.className = "chat-msg";
            div.textContent = msg.username + ": " + msg.message;

            chatWindow.appendChild(div);
            chatWindow.scrollTop = chatWindow.scrollHeight;
        });

    } catch (e) {
        console.log("Fetch error:", e);
    }
}

// FETCH EVERY 1 SECOND
setInterval(fetchMessages, 1000);

// INITIAL LOAD
fetchMessages();

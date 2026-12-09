<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Palaka Rental</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
</head>

<body class="bg-gray-100">

    <!-- NAVBAR -->
    @include('components.navbar')

    <!-- CONTENT -->
    <main class="max-w-7xl mx-auto p-6">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <!-- FOOTER -->
    @include('components.footer')


    <!-- TOAST -->
    <div id="toast" class="hidden fixed top-5 right-5 bg-green-500 text-white px-5 py-3 rounded-lg shadow-lg z-50">
        <span id="toastText"></span>
    </div>
    <script type="module">
import Chatbot from "https://cdn.jsdelivr.net/npm/flowise-embed/dist/web.js"

// ==========================================
// KONFIGURASI TIMEOUT
// ==========================================

const TIMEOUT_DURATION = 60000 // 1 menit. Ganti ke 5000 (5 detik) khusus saat testing.
const DEFAULT_TIMEOUT_MESSAGE = "Maaf, chatbot sedang tidak dapat merespon saat ini. Silakan muat ulang halaman untuk mencoba kembali."

let startTime = null
let timeoutTimer = null
let isChatBlocked = false

// ==========================================
// INISIALISASI FLOWISE CHATBOT
// ==========================================

Chatbot.init({
    chatflowid: "6ef3a198-2f31-4e0c-9ad6-177f54e8d7c4",
    apiHost: "http://localhost:3000",

    observersConfig: {

        observeUserInput: (userInput) => {

            if (isChatBlocked) {
                console.warn("Chatbot diblokir karena timeout/error sebelumnya.")
                return
            }

            if (userInput && userInput.trim() !== "") {

                console.log("Pertanyaan dikirim:", userInput)
                startTime = performance.now()

                if (timeoutTimer) clearTimeout(timeoutTimer)

                timeoutTimer = setTimeout(() => {
                    if (startTime !== null) {
                        console.warn("Chatbot timeout, tidak ada respons dalam batas waktu")
                        showResponseTime("Timeout > " + (TIMEOUT_DURATION / 1000) + " detik", true)
                        blockChatbot()
                        startTime = null
                    }
                }, TIMEOUT_DURATION)
            }
        },

        observeLoading: (loading) => {

            console.log("Loading:", loading)

            if (loading === false && startTime !== null) {
                const endTime = performance.now()
                const responseTime = ((endTime - startTime) / 1000).toFixed(2)

                console.log("Waktu respons chatbot:", responseTime + " detik")

                if (timeoutTimer) {
                    clearTimeout(timeoutTimer)
                    timeoutTimer = null
                }

                showResponseTime(responseTime + " detik", false)
                startTime = null
            }
        }
    }
})

// ==========================================
// DETEKSI ERROR RESPONSE (server down / gagal instan)
// ==========================================

function watchForErrorResponse() {

    const chatbotEl = document.querySelector("flowise-chatbot")

    if (!chatbotEl || !chatbotEl.shadowRoot) {
        console.log("Menunggu shadow root chatbot siap...")
        setTimeout(watchForErrorResponse, 500)
        return
    }

    console.log("watchForErrorResponse aktif, memantau shadow DOM chatbot.")

    const shadow = chatbotEl.shadowRoot

    const observer = new MutationObserver(() => {

        if (isChatBlocked) return

        const bubbles = shadow.querySelectorAll('[data-testid="host-bubble"]')
        if (bubbles.length === 0) return

        const lastBubble = bubbles[bubbles.length - 1]
        const text = lastBubble.textContent || ""

        const errorKeywords = ["Failed to fetch", "Error:", "ECONNREFUSED", "network error"]

        const isError = errorKeywords.some(keyword =>
            text.toLowerCase().includes(keyword.toLowerCase())
        )

        if (isError) {
            console.warn("Terdeteksi error response dari server:", text)

            if (timeoutTimer) {
                clearTimeout(timeoutTimer)
                timeoutTimer = null
            }

            showResponseTime("Gagal terhubung ke server", true)
            blockChatbot()
            startTime = null
        }
    })

    observer.observe(shadow, { childList: true, subtree: true })
}

watchForErrorResponse()

// ==========================================
// BLOKIR CHATBOT SETELAH TIMEOUT / ERROR
// ==========================================
function blockChatbot() {

    isChatBlocked = true
    console.log("blockChatbot() dipanggil, mengunci input chatbot.")

    const chatbotEl = document.querySelector("flowise-chatbot")

    if (chatbotEl) {

        let overlay = document.getElementById("chatbot-block-overlay")

        if (!overlay) {
            overlay = document.createElement("div")
            overlay.id = "chatbot-block-overlay"
            document.body.appendChild(overlay)
        }

        const rect = chatbotEl.getBoundingClientRect()

        overlay.style.position = "fixed"
        overlay.style.top = rect.top + "px"
        overlay.style.left = rect.left + "px"
        overlay.style.width = rect.width + "px"
        overlay.style.height = rect.height + "px"
        overlay.style.zIndex = "999999999"
        overlay.style.backgroundColor = "rgba(255,255,255,0.4)"
        overlay.style.cursor = "not-allowed"
        overlay.style.display = "block"
        overlay.title = DEFAULT_TIMEOUT_MESSAGE

        // Tetap coba disable textarea/button juga sebagai lapis tambahan
        if (chatbotEl.shadowRoot) {
            const inputContainer = chatbotEl.shadowRoot.querySelector('[data-testid="input"]')
            if (inputContainer) {
                const textarea = inputContainer.querySelector("textarea")
                const sendButton = inputContainer.querySelector("button")
                if (textarea) {
                    textarea.disabled = true
                    textarea.placeholder = DEFAULT_TIMEOUT_MESSAGE
                }
                if (sendButton) {
                    sendButton.disabled = true
                    sendButton.style.opacity = "0.5"
                }
            }
        }
    }

    showBlockedNotice()
}

window.addEventListener("resize", () => {
    if (isChatBlocked) {
        const overlay = document.getElementById("chatbot-block-overlay")
        const chatbotEl = document.querySelector("flowise-chatbot")
        if (overlay && chatbotEl) {
            const rect = chatbotEl.getBoundingClientRect()
            overlay.style.top = rect.top + "px"
            overlay.style.left = rect.left + "px"
            overlay.style.width = rect.width + "px"
            overlay.style.height = rect.height + "px"
        }
    }
})

function showBlockedNotice() {

    let notice = document.getElementById("chatbot-blocked-notice")

    if (!notice) {
        notice = document.createElement("div")
        notice.id = "chatbot-blocked-notice"
        notice.style.position = "fixed"
        notice.style.bottom = "90px"
        notice.style.right = "20px"
        notice.style.maxWidth = "280px"
        notice.style.zIndex = "999999"
        notice.style.padding = "12px 16px"
        notice.style.borderRadius = "8px"
        notice.style.backgroundColor = "#fee2e2"
        notice.style.color = "#991b1b"
        notice.style.boxShadow = "0 2px 10px rgba(0,0,0,0.20)"
        notice.style.fontSize = "13px"
        notice.style.fontFamily = "Arial, sans-serif"
        document.body.appendChild(notice)
    }

    notice.innerHTML = "⛔ " + DEFAULT_TIMEOUT_MESSAGE
    notice.style.display = "block"
}

// ==========================================
// MENAMPILKAN RESPONSE TIME DI WEBSITE
// ==========================================
function showResponseTime(time, isTimeout = false) {

    let element = document.getElementById("chatbot-response-time")

    if (!element) {

        element = document.createElement("div")
        element.id = "chatbot-response-time"

        element.style.position = "fixed"
        element.style.bottom = "20px"
        element.style.right = "20px"
        element.style.zIndex = "999999"

        element.style.padding = "10px 16px"
        element.style.borderRadius = "8px"
        element.style.backgroundColor = "#ffffff"
        element.style.boxShadow = "0 2px 10px rgba(0,0,0,0.20)"

        element.style.fontSize = "13px"
        element.style.fontFamily = "Arial, sans-serif"

        document.body.appendChild(element)
    }

    if (isTimeout) {
        element.innerHTML = "⚠️ Waktu respons: <strong>" + time + "</strong>"
    } else {
        element.innerHTML = "⚡ Waktu respons chatbot: <strong>" + time + "</strong>"
    }

    element.style.display = "block"

    setTimeout(() => {
        element.style.display = "none"
    }, 10000)
}
</script>

    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {

            // 🔥 INIT AOS
            AOS.init();

            // 🔔 TOAST FUNCTION
            function showToast(message) {
                let toast = document.getElementById("toast");
                let text = document.getElementById("toastText");

                text.innerText = message;
                toast.classList.remove("hidden");

                setTimeout(() => {
                    toast.classList.add("hidden");
                }, 3000);
            }

            // 🔥 TRIGGER TOAST DARI SESSION
            @if(session('success'))
                showToast("{{ session('success') }}");
            @endif

        });
    </script>

</body>
</html>
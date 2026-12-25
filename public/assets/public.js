const form = document.getElementById("shoutout-form");
const button = document.getElementById("send-button");
const feedback = document.getElementById("form-feedback");

form.addEventListener("submit", async (event) => {
  event.preventDefault();
  const name = document.getElementById("name").value.trim();
  const message = document.getElementById("message").value.trim();
  if (!name || !message) return showFeedback("Nama dan ucapan wajib diisi.", "error");

  button.disabled = true;
  button.innerHTML = "<span>MENGIRIM...</span><span>…</span>";
  feedback.className = "feedback";
  try {
    const response = await fetch("/.netlify/functions/submit-message", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ name, message })
    });
    const result = await response.json();
    if (!response.ok) throw new Error(result.error || "Pesan gagal dikirim.");
    form.reset();
    showFeedback("Ucapan berhasil dikirim. Terima kasih sudah ikut meramaikan! ✨", "success");
  } catch (error) {
    showFeedback(error.message || "Terjadi kesalahan. Coba lagi.", "error");
  } finally {
    button.disabled = false;
    button.innerHTML = "<span>KIRIM UCAPAN</span><span aria-hidden=\"true\">↗</span>";
  }
});

function showFeedback(message, type) {
  feedback.textContent = message;
  feedback.className = `feedback ${type}`;
}

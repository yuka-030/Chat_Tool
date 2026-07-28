document.addEventListener("DOMContentLoaded", () => {
  const chatLog = document.getElementById("chat-log");
  const roomId = window.CHATTERLY_ROOM_ID;
  const isFiltering = window.CHATTERLY_IS_FILTERING;

  let lastId = 0;
  const lastElement = chatLog.querySelector(".chat-block:last-child");
  if (lastElement) {
    lastId = parseInt(lastElement.dataset.id, 10);
  }

  if (!isFiltering) {
    setInterval(async () => {
      try {
        const res = await fetch(
          `/chatTool/Public/Chat/poll/${roomId}?last_id=${lastId}`,
        );
        if (!res.ok) return;

        const newMessages = await res.json();
        newMessages.forEach((m) => {
          const block = document.createElement("div");
          block.className = "chat-block chat-block-theirs";
          block.dataset.id = m.id;

          const bubbleHtml = m.stamp_image
            ? `<img src="/chatTool/Public/images/${m.stamp_image}" class="stamp-only" alt="スタンプ">`
            : `<div class="chat-bubble">${m.chat}</div>`;

          block.innerHTML = `
                        <div class="chat-meta-row">
                            <span class="chat-name">${m.user_name}</span>
                            <span class="chat-datetime">
                                <span class="chat-date">${m.created_at.split(" ")[0]}</span>
                                <span class="chat-time">${m.created_at.split(" ")[1] ? m.created_at.split(" ")[1].slice(0, 5) : ""}</span>
                            </span>
                        </div>
                        <div class="chat-main-row">
                            <img src="/chatTool/Public/images/${m.user_icon}" class="chat-icon" alt="アイコン">
                            ${bubbleHtml}
                        </div>
                    `;
          chatLog.appendChild(block);
          lastId = m.id;
        });
      } catch (e) {
        console.error("ポーリング失敗", e);
      }
    }, 3000);
  }

  window.toggleStampPicker = function () {
    document.getElementById("stamp-send-picker").classList.toggle("open");
  };

  window.toggleReactionPicker = function (chatId) {
    const picker = document.getElementById("reaction-picker-" + chatId);
    picker.classList.toggle("open");
  };
});

<?php
// Check session in view as backup: allow admin or user
if (!session()->get('admin_logged_in') && !session()->get('user_logged_in')) {
  header("Location: " . base_url('admin/login'));
  exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>GhostLAN</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <meta charset="UTF-8">
  <link rel="icon" href="<?= base_url('ghost.png') ?>" type="image/png" />
  <style>
    @import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@300;400;500;600;700&display=swap');
    
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      -webkit-tap-highlight-color: transparent;
    }

    body {
      font-family: 'JetBrains Mono', 'Courier New', monospace;
      background-color: #ffffff;
      height: 100vh;
      margin: 0;
      padding: 0;
      overflow: hidden;
      color: #000000;
      position: fixed;
      width: 100%;
    }

    .app-container {
      display: flex;
      flex-direction: column;
      height: 100vh;
      width: 100%;
      background-color: #fff;
      position: relative;
      border: 2px solid #000000;
    }

    /* Header Styles */
    .header {
      padding: 15px 20px;
      background: #f5f5f5;
      color: #000000;
      text-align: left;
      font-weight: 400;
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: sticky;
      top: 0;
      z-index: 100;
      border-bottom: 2px solid #000000;
      font-size: 14px;
      user-select: none;
    }

    .header h1 {
      font-size: 18px;
      margin: 0;
      flex-grow: 1;
      font-weight: 400;
    }

    .header h1::before {
      content: "";
      color: #666;
    }

    .clear-button {
      background-color: transparent;
      color: #000000;
      border: 1px solid #000000;
      padding: 6px 12px;
      border-radius: 0;
      font-size: 12px;
      cursor: pointer;
      font-weight: 400;
      transition: all 0.2s ease;
      font-family: 'JetBrains Mono', monospace;
      min-width: 80px;
      box-sizing: border-box;
      text-align: center;
      display: inline-block;
      user-select: none;
    }

    .clear-button:hover {
      background-color: #000000;
      color: #fff;
    }

    .clear-button:active {
      transform: scale(0.95);
    }
    .header button:not(:last-child) {
      margin-right: 8px;
    }

    /* Chat Container */
    #chat-box {
      flex: 1;
      overflow-y: auto;
      overflow-x: hidden;
      padding: 20px 20px 80px 20px;
      background: #fff;
      -webkit-overflow-scrolling: touch;
      position: relative;
      scroll-behavior: smooth;
    }

    /* Message Container */
    .message-container {
      margin-bottom: 20px;
      display: flex;
      align-items: flex-start;
      animation: terminalType 0.5s ease;
      font-family: 'JetBrains Mono', monospace;
      font-size: 13px;
    }

    .message-container:last-child {
      margin-bottom: 40px;
    }

    @keyframes terminalType {
      from { 
        opacity: 0; 
        transform: translateX(-10px); 
      }
      to { 
        opacity: 1; 
        transform: translateX(0); 
      }
    }

    .message-container.sent {
      justify-content: flex-start;
    }

    .message-container.received {
      justify-content: flex-start;
    }

    /* Avatar Styles */
    .message-avatar {
      width: 24px;
      height: 24px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 400;
      font-size: 12px;
      margin-right: 10px;
      color: #555;
      min-width: 24px;
    }

    .received .message-avatar {
      order: 1;
    }

    .sent .message-avatar {
      order: 1;
    }

    /* Message Bubble */
    .message-bubble {
      max-width: calc(100% - 40px);
      padding: 0;
      border-radius: 0;
      position: relative;
      word-wrap: break-word;
      animation: none;
    }

    .sent .message-bubble {
      background: transparent;
      color: #000000;
      order: 2;
    }

    .received .message-bubble {
      background: transparent;
      color: #000000;
      order: 2;
    }

    /* Message Content */
    .message-content {
      font-size: 13px;
      line-height: 1.6;
      margin-bottom: 4px;
    }

    .message-content::before {
      color: #666;
      margin-right: 8px;
    }

    .sent .message-content::before {
      content: "> ";
    }

    .received .message-content::before {
      content: "< ";
    }

    .message-info {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-top: 2px;
    }

    .message-sender {
      font-size: 11px;
      font-weight: 400;
      color: #666;
    }

    .message-time {
      font-size: 11px;
      color: #888;
      font-weight: 400;
    }

    .message-sender::before {
      content: "[";
      color: #aaa;
    }

    .message-sender::after {
      content: "]";
      color: #aaa;
    }

    .message-time::before {
      content: "(";
      color: #aaa;
    }

    .message-time::after {
      content: ")";
      color: #aaa;
    }

    .sent .message-info {
      justify-content: flex-start;
    }

    .received .message-info {
      justify-content: flex-start;
    }

    /* Empty Chat State */
    .empty-chat {
      text-align: center;
      color: #555;
      padding: 60px 20px;
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 80%;
    }

    .empty-chat .chat-icon {
      width: 60px;
      height: 60px;
      margin: 0 auto 20px;
      padding: 15px;
      border: 1px solid #ccc;
      border-radius: 0;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .empty-chat svg {
      width: 30px;
      height: 30px;
      fill: #aaa;
    }

    .empty-chat h3 {
      font-size: 16px;
      font-weight: 400;
      margin-bottom: 8px;
      color: #333;
    }

    .empty-chat h3::before {
      content: "$ ";
    }

    .empty-chat p {
      font-size: 12px;
      line-height: 1.5;
      color: #666;
    }

    /* Message Input Area */
    .input-area {
      background-color: #f5f5f5;
      padding: 16px 20px;
      border-top: 1px solid #ddd;
      position: sticky;
      bottom: 0;
      width: 100%;
      z-index: 100;
    }

    .input-section {
      margin-bottom: 12px;
    }

    .input-label {
      font-size: 11px;
      color: #666;
      margin-bottom: 6px;
      font-weight: 400;
      display: block;
    }

    .input-label::before {
      content: "$ ";
    }

    .name-input-wrapper {
      position: relative;
      display: flex;
      align-items: center;
    }

    #nameInput {
      width: 100%;
      padding: 8px 12px 8px 20px;
      border-radius: 0;
      border: 1px solid #ccc;
      background-color: #fff;
      color: #000000;
      font-size: 13px;
      font-family: 'JetBrains Mono', monospace;
      transition: all 0.2s ease;
      user-select: none;
    }

    .name-icon {
      position: absolute;
      left: 6px;
      width: 12px;
      height: 12px;
      fill: #666;
      z-index: 10;
    }

    .message-input-container {
      display: flex;
      align-items: center;
      gap: 12px;
      position: relative;
    }

    #messageInput {
      flex: 1;
      padding: 8px 12px;
      border-radius: 0;
      border: 1px solid #ccc;
      background-color: #fff;
      color: #000000;
      font-size: 13px;
      font-family: 'JetBrains Mono', monospace;
      transition: all 0.2s ease;
      user-select: none;
    }

    input:focus {
      outline: none;
      border-color: #000000;
      background-color: #fff;
    }

    input::placeholder {
      color: #aaa;
      font-style: italic;
    }

    #sendButton {
      width: auto;
      min-width: 80px;
      height: 32px;
      border-radius: 0;
      background: transparent;
      color: #000;
      display: inline-block;
      align-items: center;
      justify-content: center;
      border: 1px solid #000;
      cursor: pointer;
      transition: all 0.2s ease;
      font-family: 'JetBrains Mono', monospace;
      font-size: 12px;
      box-shadow: none;
      margin-left: 0;
      padding: 6px 12px;
      font-weight: 400;
      text-align: center;
      user-select: none;
    }

    #sendButton:disabled {
      color: #aaa;
      border-color: #aaa;
      background: #fff;
      cursor: not-allowed;
    }

    #sendButton:hover, #sendButton:focus {
      background-color: #000;
      color: #fff;
      border-color: #000;
      outline: none;
    }

    #sendButton:active {
      transform: scale(0.95);
    }

    /* Terminal cursor animation */
    .terminal-cursor {
      display: inline-block;
      background-color:rgb(255, 255, 255);
      width: 8px;
      height: 14px;
      animation: blink 1s step-end infinite;
    }

    @keyframes blink {
      0%, 50% { opacity: 1; }
      51%, 100% { opacity: 0; }
    }

    /* Modal Styles */
    .modal {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: rgba(255, 255, 255, 0.6); 
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 1000;
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s ease;
      user-select: none;
    }

    .modal.active {
      opacity: 1;
      visibility: visible;
    }

    .modal-content {
      background-color: #fff;
      width: 90%;
      max-width: 400px;
      border: 1px solid #000000;
      border-radius: 0;
      overflow: hidden;
      animation: modalSlide 0.3s ease;
    }

    @keyframes modalSlide {
      from { transform: translateY(-30px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }

    .modal-header {
      padding: 15px 20px 10px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    .modal-header h3 {
      font-size: 14px;
      font-weight: 400;
      margin: 0;
      color: #000000;
    }

    .modal-header h3::before {
      content: "$ ";
      color: #666;
    }

    .modal-body {
      padding: 15px 20px;
      text-align: left;
      color: #333;
      font-size: 12px;
      line-height: 1.6;
    }

    .modal-footer {
      display: flex;
      border-top: 1px solid #ddd;
    }

    .modal-button {
      flex: 1;
      padding: 12px;
      text-align: center;
      font-size: 12px;
      font-weight: 400;
      background: transparent;
      border: none;
      cursor: pointer;
      transition: background-color 0.2s ease;
      font-family: 'JetBrains Mono', monospace;
    }

    .cancel-button {
      color: #666;
      border-right: 1px solid #ddd;
    }

    .cancel-button:hover {
      background-color: #000000;
      color: #ffffff;
    }

    .confirm-button {
      color: #000000;
    }

    .confirm-button:hover {
      background-color: #000000;
      color: #fff;
    }

    /* Desktop specific styles */
    @media (min-width: 768px) {
      .app-container {
        max-width: 800px;
        height: 90vh;
        margin: 5vh auto;
        border-radius: 0;
        overflow: hidden;
      }

      .header {
        border-radius: 0;
      }

      .input-area {
        border-radius: 0;
      }

      #chat-box {
        padding: 25px 25px 80px 25px;
      }
    }

    /* Mobile specific styles for better scrolling */
    @media (max-width: 767px) {
      #chat-box {
        padding: 20px 20px 100px 20px;
      }
      
      .message-container:last-child {
        margin-bottom: 60px;
      }

      body {
        position: relative;
        overflow: auto;
        min-height: 100vh;
        -webkit-overflow-scrolling: touch;
      }

      .app-container {
        height: 100vh;
      }

      #chat-box {
        touch-action: pan-y;
        -webkit-overflow-scrolling: touch;
        max-height: calc(100vh - 112px);
        overflow-y: auto;
      }
    }

    /* Enhanced Scrollbar Styling */
    #chat-box::-webkit-scrollbar {
      width: 8px;
    }

    #chat-box::-webkit-scrollbar-track {
      background: #f5f5f5;
      border-radius: 0;
    }

    #chat-box::-webkit-scrollbar-thumb {
      background: #aaa;
      border-radius: 0;
      border: 1px solid #ddd;
    }

    #chat-box::-webkit-scrollbar-thumb:hover {
      background: #888;
    }

    #chat-box::-webkit-scrollbar-thumb:active {
      background: #666;
    }

    #chat-box {
      scrollbar-width: thin;
      scrollbar-color: #aaa #f5f5f5;
    }

    /* Loading animation for messages */
    .loading-message {
      color: #666;
      font-style: italic;
    }

    .loading-message::after {
      content: '';
      display: inline-block;
      width: 8px;
      height: 14px;
      background: #666;
      animation: blink 1s step-end infinite;
      margin-left: 4px;
    }

    /* Terminal welcome message styling */
    .terminal-welcome {
      color: #666;
      font-size: 11px;
      margin-bottom: 10px;
      border-left: 2px solid #ccc;
      padding-left: 10px;
    }

    /* Scroll to bottom indicator */
    .scroll-indicator {
      position: absolute;
      bottom: 20px;
      right: 20px;
      background: #000000;
      color: white;
      padding: 8px 12px;
      border-radius: 20px;
      font-size: 11px;
      cursor: pointer;
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s ease;
      z-index: 50;
      border: 1px solid #000000;
    }

    .scroll-indicator.visible {
      opacity: 1;
      visibility: visible;
    }

    .scroll-indicator:hover {
      background: #333333;
    }

    .header, .header *, .auth-footer {
      user-select: none;
    }

    .header img[alt="GhostLAN ghost logo"] {
      pointer-events: none;
      -webkit-user-drag: none;
      user-drag: none;
    }

    .input-label,
    #nameInput,
    #messageInput,
    #sendButton {
      user-select: none;
    }

    /* Drop overlay for drag & drop uploads */
    .drop-overlay {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      pointer-events: none;
      opacity: 0;
      transition: opacity 0.15s ease, background-color 0.15s ease;
      z-index: 40;
      font-family: 'JetBrains Mono', monospace;
      font-size: 14px;
      color: #000000;
    }
    
    .drop-overlay.visible {
      pointer-events: auto;
      opacity: 1;
      background-color: rgba(0, 0, 0, 0.06);
    }
    
    #chat-box.drag-over {
      outline: 2px dashed rgba(0, 0, 0, 0.6);
    }
  </style>
</head>
<body>
  <div class="app-container">
    <div class="header">
      <img src="<?= base_url('ghost.png') ?>" alt="GhostLAN ghost logo" style="height:28px;width:28px;margin-right:10px;vertical-align:middle;display:inline-block;">
      <h1 style="display:inline-block;vertical-align:middle;margin:0;font-size:18px;font-weight:400;">GhostLAN</h1>
      <button class="clear-button" id="clearButton">Clear</button>
      <button class="clear-button" onclick="logout()">Logout</button>
    </div>

    <div id="chat-box">
      <!-- Scroll to bottom indicator -->
      <div class="scroll-indicator" id="scrollIndicator">
        ↓ New messages
      </div>
      <!-- Drop overlay for drag & drop uploads -->
      <div class="drop-overlay" id="dropOverlay" aria-hidden="true">Drop files to upload</div>
    </div>

    <div class="input-area">
      <div class="input-section">
        <label class="input-label">Chat Console</label>
        <div class="name-input-wrapper" style="position: relative;">
          <svg class="name-icon" viewBox="0 0 24 24">
            <path d="M12 2C13.1 2 14 2.9 14 4C14 5.1 13.1 6 12 6C10.9 6 10 5.1 10 4C10 2.9 10.9 2 12 2ZM21 9V7L15 4V6L21 9ZM15 10.26L21 7.26V9.26L15 12.26V10.26ZM12 7C16.42 7 20 8.79 20 11V13C20 15.21 16.42 17 12 17S4 15.21 4 13V11C4 8.79 7.58 7 12 7Z"/>
          </svg>
          <input type="text" id="nameInput" placeholder="guest" value="<?= session()->get('admin_username') ?? session()->get('user_username') ?? 'guest' ?>" readonly>
        </div>
      </div>
      
      <form id="chatForm" class="message-input-container">
        <input type="text" id="messageInput" placeholder="send message..." required autocomplete="off">
        <!-- Hidden file input for mobile uploads -->
        <input type="file" id="fileInput" style="display:none;" />
        <button type="button" id="uploadButton" title="Upload" style="margin-left:6px;padding:8px 10px;border:1px solid #28a745;background:transparent;color:#28a745;display:flex;align-items:center;justify-content:center;"> 
          <!-- Green upload arrow SVG -->
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M12 4v12" stroke="#28a745" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M5 11l7-7 7 7" stroke="#28a745" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M21 20H3" stroke="#28a745" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </button>
        <button type="submit" id="sendButton">Send</button>
      </form>
    </div>
  </div>

  <!-- Confirmation Modal -->
  <div class="modal" id="confirmModal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Clear All Messages</h3>
      </div>
      <div class="modal-body">
        <p>WARNING: You are about to permanently delete all message history.</p>
        <p>This operation cannot be undone.</p>
        <label for="secretInput" style="display:block;margin-top:10px;">Enter admin password to confirm:</label>
        <input type="password" id="secretInput" autocomplete="off" style="width:100%;margin-top:5px;padding:6px;font-family:'JetBrains Mono',monospace;" />
        <div id="secretError" style="color:#b00;font-size:12px;display:none;margin-top:5px;text-align:center;"></div>
      </div>
      <div class="modal-footer">
        <button class="modal-button cancel-button" id="cancelClear">[n] Cancel</button>
        <button class="modal-button confirm-button" id="confirmClear" disabled>[y] Delete</button>
      </div>
    </div>
  </div>

  <!-- Logout Confirmation Modal -->
  <div class="modal" id="logoutModal">
    <div class="modal-content">
      <div class="modal-header">
        <h3>Confirm Logout</h3>
      </div>
      <div class="modal-body">
        <p>Are you sure you want to logout?</p>
      </div>
      <div class="modal-footer">
        <button class="modal-button cancel-button" id="logoutCancel">No</button>
        <button class="modal-button confirm-button" id="logoutConfirm">Yes</button>
      </div>
    </div>
  </div>

  <script>
    const baseURL = '<?= base_url() ?>';

    // DOM elements
    const chatBox = document.getElementById("chat-box");
    const nameInput = document.getElementById("nameInput");
    const messageInput = document.getElementById("messageInput");
    const sendButton = document.getElementById("sendButton");
    const fileInput = document.getElementById("fileInput");
    const uploadButton = document.getElementById("uploadButton");
    const clearButton = document.getElementById("clearButton");
    const confirmModal = document.getElementById("confirmModal");
    const cancelClear = document.getElementById("cancelClear");
    const confirmClear = document.getElementById("confirmClear");
    const scrollIndicator = document.getElementById("scrollIndicator");
    const secretInput = document.getElementById("secretInput");
    const secretError = document.getElementById("secretError");
    const logoutModal = document.getElementById("logoutModal");
    const logoutConfirmBtn = document.getElementById("logoutConfirm");
    const logoutCancelBtn = document.getElementById("logoutCancel");
    
    // Track if user is at bottom of chat
    let userScrolledUp = false;
    let shouldAutoScroll = true;
    // Track rendering state to avoid full re-renders (prevent blink)
    let lastRenderedTs = 0;
    let renderedCount = 0;
    let initializedChat = false;

    // Enhanced scroll management with better threshold for mobile
    function isAtBottom() {
      const isMobile = window.matchMedia && window.matchMedia('(max-width: 767px)').matches;
      const threshold = isMobile ? Math.max(48, Math.round(chatBox.clientHeight * 0.08)) : 200;
      return (chatBox.scrollHeight - chatBox.scrollTop - chatBox.clientHeight) <= threshold;
    }

    function scrollToBottom(force = false) {
      if (force || shouldAutoScroll) {
        const isMobile = window.matchMedia && window.matchMedia('(max-width: 767px)').matches;
        const target = isMobile ? chatBox.scrollHeight : (chatBox.scrollHeight + 50); 

        const start = chatBox.scrollTop;
        const distance = target - start;
        const duration = 500;
        const startTime = performance.now();

        function animateScroll(currentTime) {
          const elapsed = currentTime - startTime;
          const progress = Math.min(elapsed / duration, 1);
          const ease = 1 - Math.pow(1 - progress, 3);
          chatBox.scrollTop = start + distance * ease;

          if (progress < 1) {
            requestAnimationFrame(animateScroll);
          } else {
            hideScrollIndicator();
          }
        }

        requestAnimationFrame(animateScroll);
      }
    }

    function showScrollIndicator() {
      scrollIndicator.classList.add('visible');
    }

    function hideScrollIndicator() {
      scrollIndicator.classList.remove('visible');
    }

    // Show a small temporary banner inside the chat when admin clears or important events happen
    function showBanner(message) {
      try {
        const existing = document.getElementById('chatBanner');
        if (existing) existing.remove();

        const banner = document.createElement('div');
        banner.id = 'chatBanner';
        banner.textContent = message;
        Object.assign(banner.style, {
          background: '#fff8dc',
          color: '#222',
          padding: '8px 10px',
          textAlign: 'center',
          fontSize: '13px',
          borderBottom: '1px solid #eee',
          position: 'sticky',
          top: '0',
          zIndex: '200'
        });

        // Insert banner at top of chat box
        if (chatBox.firstChild) chatBox.insertBefore(banner, chatBox.firstChild);
        else chatBox.appendChild(banner);

        // Fade out and remove after a short delay
        setTimeout(() => {
          banner.style.transition = 'opacity 0.4s ease';
          banner.style.opacity = '0';
          setTimeout(() => banner.remove(), 450);
        }, 2800);
      } catch (e) {
        // ignore
      }
    }
    
    function logout() {
      showLogoutModal();
    }

    function showLogoutModal() {
      if (!logoutModal) return;
      logoutModal.classList.add('active');
      logoutModal.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
      setTimeout(() => logoutConfirmBtn && logoutConfirmBtn.focus(), 150);
    }

    // Upload button behavior: open file picker and handle selection
    if (uploadButton && fileInput) {
      uploadButton.addEventListener('click', function (e) {
        e.preventDefault();
        fileInput.click();
      });

      fileInput.addEventListener('change', function (e) {
        const files = fileInput.files;
        if (files && files.length > 0) {
          // Use existing uploadFiles helper to send the selected files
          uploadFiles(files);
          // Clear selection to allow re-uploading same file later
          fileInput.value = '';
        }
      });
    }

    function closeLogoutModal() {
      if (!logoutModal) return;
      logoutModal.classList.remove('active');
      logoutModal.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = 'auto';
    }

    // Generate initials from name
    function getInitials(name) {
      return name
        .split(' ')
        .map(word => word[0])
        .join('')
        .toUpperCase()
        .slice(0, 2);
    }

    // Get current time formatted
    function getCurrentTime() {
      const now = new Date();
      return now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    }

    // Create message element
    function createMessageElement(name, message, timestamp, isSent = false) {
      const messageContainer = document.createElement('div');
      messageContainer.className = `message-container ${isSent ? 'sent' : 'received'}`;

      const avatar = document.createElement('div');
      avatar.className = 'message-avatar';
      avatar.textContent = getInitials(name);

      const bubble = document.createElement('div');
      bubble.className = 'message-bubble';

      const content = document.createElement('div');
      content.className = 'message-content';
      content.textContent = message;

      const info = document.createElement('div');
      info.className = 'message-info';

      const sender = document.createElement('span');
      sender.className = 'message-sender';
      sender.textContent = isSent ? 'you' : name.toLowerCase();

      const time = document.createElement('span');
      time.className = 'message-time';
      time.textContent = timestamp || getCurrentTime();

      info.appendChild(sender);
      info.appendChild(time);
      bubble.appendChild(content);
      bubble.appendChild(info);

      messageContainer.appendChild(avatar);
      messageContainer.appendChild(bubble);

      return messageContainer;
    }

    // Render a single item (chat or upload) into a DOM element
    function renderItemElement(item) {
      if (!item) return null;
      if (item.type === 'chat') {
        const isSent = item.sender === nameInput.value.trim();
        return createMessageElement(
          item.sender,
          item.message,
          item.created_at || getCurrentTime(),
          isSent
        );
      }

      if (item.type === 'upload') {
        const uploader = item.uploader || 'unknown';
        const timeMeta = item.meta && item.meta.time ? item.meta.time : '';
        const timeDisplay = timeMeta ? '[' + new Date(timeMeta).toLocaleTimeString([], {hour:'2-digit', minute:'2-digit'}) + ']' : '';
        const fileName = item.file || '';
        const url = baseURL + 'uploads/chat/' + encodeURIComponent(fileName);

        const line = document.createElement('div');
        line.className = 'message-line message-container received';
        line.style.fontFamily = 'JetBrains Mono, monospace';
        line.style.marginBottom = '10px';

        const senderSpan = document.createElement('span');
        senderSpan.style.color = '#000';
        senderSpan.style.fontWeight = '700';
        senderSpan.textContent = uploader + ' ';

        const timeSpan = document.createElement('span');
        timeSpan.style.color = '#000';
        timeSpan.style.fontWeight = '400';
        timeSpan.textContent = timeDisplay + ' ';

        const colonSpan = document.createElement('span');
        colonSpan.style.fontWeight = '700';
        colonSpan.textContent = ': ';

        const link = document.createElement('a');
        link.href = url;
        link.target = '_blank';
        link.style.fontFamily = 'inherit';
        link.style.color = '#007700';
        link.style.textDecoration = 'underline';
        link.style.fontWeight = '700';
        link.textContent = fileName;

        line.appendChild(senderSpan);
        line.appendChild(timeSpan);
        line.appendChild(colonSpan);
        line.appendChild(link);

        return line;
      }

      return null;
    }

    // Track last cleared timestamp so clients detect admin clears
    window.chatLastCleared = window.chatLastCleared || null;

    // Load combined messages (chat + uploads) from server
    async function loadChat() {
      try {
        const response = await fetch(baseURL + 'chat/combined');

        // Check header indicating last cleared timestamp
        const clearedAt = response.headers.get('X-Chat-Cleared-At');
        if (clearedAt) {
          // If we've seen a previous cleared timestamp and it's different, gracefully clear UI
          if (window.chatLastCleared && window.chatLastCleared !== clearedAt) {
            // Clear DOM without a full page reload to avoid visible refresh
            chatBox.innerHTML = '';
            lastRenderedTs = 0;
            renderedCount = 0;
            initializedChat = false;
            // Show a subtle banner informing users
            showBanner('Chat cleared by admin');
          }
          // Store for next poll
          window.chatLastCleared = clearedAt;
        }
        if (!response.ok) {
          throw new Error(`HTTP error! status: ${response.status}`);
        }

        const items = await response.json();

        // If no items, show empty placeholder only if nothing initialized yet
        if (!items || items.length === 0) {
          if (!initializedChat) {
            chatBox.innerHTML = `
              <div class="empty-chat" id="emptyChat">
                <div class="chat-icon">
                  <svg viewBox="0 0 24 24">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                    <polyline points="17 8 12 3 7 8"/>
                    <line x1="12" y1="3" x2="12" y2="15"/>
                  </svg>
                </div>
                <h3>No messages yet</h3>
                <p>Start the conversation by sending a message</p>
              </div>
            `;
            hideScrollIndicator();
          }
          return;
        }

        // If server returned fewer items than we have rendered, it means messages were cleared server-side.
        // Remove empty placeholder if present because we now have items to show
        const emptyEl = document.getElementById('emptyChat');
        if (emptyEl) {
          emptyEl.remove();
        }
        if (items.length < renderedCount) {
          // Reset and fully re-render
          chatBox.innerHTML = '';
          lastRenderedTs = 0;
          renderedCount = 0;
          initializedChat = false;
        }

        // If not initialized, render all items at once without clearing first (prevents blink)
        if (!initializedChat) {
          const frag = document.createDocumentFragment();
          items.forEach(item => {
            const el = renderItemElement(item);
            if (el) frag.appendChild(el);
          });
          chatBox.appendChild(frag);
          // update state
          const last = items[items.length - 1];
          lastRenderedTs = Number(last.timestamp || 0);
          renderedCount = items.length;
          initializedChat = true;
        } else {
          // Append only new items with timestamp greater than lastRenderedTs
          const newItems = items.filter(it => Number(it.timestamp || 0) > Number(lastRenderedTs));
          if (newItems.length > 0) {
            const frag = document.createDocumentFragment();
            newItems.forEach(item => {
              const el = renderItemElement(item);
              if (el) frag.appendChild(el);
            });
            chatBox.appendChild(frag);
            const lastNew = newItems[newItems.length - 1];
            lastRenderedTs = Number(lastNew.timestamp || lastRenderedTs);
            renderedCount += newItems.length;
          }
        }

        const atBottom = isAtBottom();
        if (atBottom) {
          setTimeout(() => {
            scrollToBottom(true);
          }, 100);
        } else {
          showScrollIndicator();
        }

      } catch (error) {
        console.error('Error loading messages:', error);
        chatBox.innerHTML = `
          <div style="text-align:center;color:#b00;padding:40px;font-size:13px;">
            Error loading messages. Please refresh.
          </div>
        `;
      }
    }

    // Send message
    document.getElementById("chatForm").addEventListener("submit", async function (e) {
      e.preventDefault();

      const name = nameInput.value.trim();
      const message = messageInput.value.trim();

      if (!message) {
        messageInput.focus();
        return;
      }

      // Disable button during send
      sendButton.disabled = true;
      sendButton.textContent = "...";
      messageInput.disabled = true;
      
      try {
        const formData = new FormData();
        formData.append('message', message);
        // If a file is selected in the file input, include it as well
        if (fileInput && fileInput.files && fileInput.files[0]) {
          formData.append('file', fileInput.files[0], fileInput.files[0].name);
          // clear file input after attaching
          fileInput.value = '';
        }
        
        const response = await fetch(baseURL + 'chat/send', {
          method: 'POST',
          body: formData
        });
        
        if (response.ok) {
          messageInput.value = "";
          messageInput.disabled = false;
          messageInput.focus();
          await loadChat();
        }
      } catch (error) {
        console.error('Error sending message:', error);
      } finally {
        sendButton.disabled = false;
        sendButton.textContent = "Send";
        messageInput.disabled = false;
      }
    });

    // Clear chat function
    async function deleteChat() {
      const password = secretInput.value;
      
      if (!password) {
        secretError.textContent = 'Please enter password';
        secretError.style.display = 'block';
        return;
      }
      
      try {
        const formData = new FormData();
        formData.append('secret', password);
        
        const response = await fetch(baseURL + 'chat/delete', {
          method: 'POST',
          body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
          closeModal();
          await loadChat();
        } else {
          secretError.textContent = result.error || 'Invalid password';
          secretError.style.display = 'block';
        }
      } catch (error) {
        console.error('Error deleting messages:', error);
        secretError.textContent = 'Error deleting messages';
        secretError.style.display = 'block';
      }
    }

    // Modal functions
    function showModal() {
      confirmModal.classList.add('active');
      document.body.style.overflow = 'hidden';
      secretInput.value = '';
      secretError.style.display = 'none';
      confirmClear.disabled = true;
      setTimeout(() => secretInput.focus(), 200);
    }

    function closeModal() {
      confirmModal.classList.remove('active');
      document.body.style.overflow = 'auto';
    }

    // Event Listeners
    clearButton.addEventListener("click", showModal);
    cancelClear.addEventListener("click", closeModal);
    
    logoutCancelBtn.addEventListener("click", closeLogoutModal);
    logoutConfirmBtn.addEventListener("click", function () {
      window.location.href = baseURL + 'admin/logout';
    });

    confirmClear.addEventListener("click", deleteChat);

    // Monitor scroll position
    chatBox.addEventListener('scroll', function() {
      const atBottom = isAtBottom();
      
      if (atBottom) {
        shouldAutoScroll = true;
        userScrolledUp = false;
        hideScrollIndicator();
      } else {
        shouldAutoScroll = false;
        userScrolledUp = true;
        
        const hasMessages = chatBox.querySelectorAll('.message-container').length > 0;
        if (hasMessages && userScrolledUp) {
          showScrollIndicator();
        }
      }
    });

    // Click scroll indicator to go to bottom
    scrollIndicator.addEventListener('click', function() {
      shouldAutoScroll = true;
      userScrolledUp = false;
      scrollToBottom(true);
    });

    // Password validation for clear chat
    secretInput.addEventListener('input', function() {
      if (secretInput.value.length === 0) {
        confirmClear.disabled = true;
        secretError.style.display = 'none';
        secretError.textContent = '';
      } else {
        confirmClear.disabled = false;
      }
    });

    secretInput.addEventListener('keydown', function(e) {
      if (e.key === 'Enter' && !confirmClear.disabled) {
        e.preventDefault();
        deleteChat();
      }
    });

    // Close modals when clicking outside
    confirmModal.addEventListener("click", function(e) {
      if (e.target === confirmModal) {
        closeModal();
      }
    });

    logoutModal.addEventListener('click', function(e) {
      if (e.target === logoutModal) {
        closeLogoutModal();
      }
    });

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        if (confirmModal.classList.contains('active')) {
          closeModal();
        }
        if (logoutModal.classList.contains('active')) {
          closeLogoutModal();
        }
      }
      
      if (e.ctrlKey && e.key === 'l') {
        e.preventDefault();
        showModal();
      }
      
      // Press Space or Enter when scroll indicator is visible to scroll to bottom
      if ((e.key === ' ' || e.key === 'Enter') && scrollIndicator.classList.contains('visible')) {
        e.preventDefault();
        shouldAutoScroll = true;
        userScrolledUp = false;
        scrollToBottom(true);
      }
    });

    // Initialize
    window.addEventListener('load', async function() {
      await loadChat();
      
      // Focus message input
      setTimeout(() => {
        messageInput.focus();
      }, 300);
      
      // Auto refresh every 2 seconds
      setInterval(loadChat, 2000);

      // Drag & Drop upload support
      const dropOverlay = document.getElementById('dropOverlay');

      function showDropOverlay() {
        dropOverlay.classList.add('visible');
        dropOverlay.setAttribute('aria-hidden', 'false');
        chatBox.classList.add('drag-over');
      }

      function hideDropOverlay() {
        dropOverlay.classList.remove('visible');
        dropOverlay.setAttribute('aria-hidden', 'true');
        chatBox.classList.remove('drag-over');
      }

      function prevent(e) {
        e.preventDefault();
        e.stopPropagation();
      }

      // Prevent browser default behavior for window-level drag/drop
      window.addEventListener('dragover', prevent);
      window.addEventListener('drop', prevent);

      ['dragenter', 'dragover'].forEach(evt => {
        chatBox.addEventListener(evt, function(e) {
          prevent(e);
          showDropOverlay();
        });
      });

      // Use 'dragleave' on the overlay as well and 'drop' on chatBox
      chatBox.addEventListener('dragleave', function(e) {
        prevent(e);
        // hide overlay only when leaving the chatBox
        hideDropOverlay();
      });

      chatBox.addEventListener('drop', function(e) {
        prevent(e);
        const files = e.dataTransfer && e.dataTransfer.files ? e.dataTransfer.files : [];
        if (files.length > 0) {
          uploadFiles(files);
        }
        hideDropOverlay();
      });

      // Upload files via fetch to chat/send
      async function uploadFiles(fileList) {
        for (let i = 0; i < fileList.length; i++) {
          const file = fileList[i];
          try {
            // small visual feedback
            const placeholder = document.createElement('div');
            placeholder.className = 'message-line message-container received loading-message';
            placeholder.textContent = 'Uploading ' + file.name + '...';
            chatBox.appendChild(placeholder);
            scrollToBottom(true);

            const formData = new FormData();
            formData.append('file', file, file.name);

            const res = await fetch(baseURL + 'chat/send', {
              method: 'POST',
              body: formData
            });

            let json = null;
            try {
              json = await res.json();
            } catch (e) {
              console.error('Invalid JSON response from upload', e);
            }

            placeholder.remove();

            if (res.ok && json && json.success) {
              // Refresh chat to get the uploaded file entry (incremental append will pick it up)
              await loadChat();
            } else {
              const err = document.createElement('div');
              err.style.color = '#b00';
              err.style.padding = '6px';
              const msg = (json && json.error) ? json.error : (res.status ? 'HTTP ' + res.status : 'Upload failed');
              err.textContent = 'Upload failed: ' + msg;
              chatBox.appendChild(err);
            }
          } catch (e) {
            console.error('Upload error', e);
            const err = document.createElement('div');
            err.style.color = '#b00';
            err.style.padding = '6px';
            err.textContent = 'Upload error';
            chatBox.appendChild(err);
          }
        }
      }
    });

    // Check session every 30 seconds
    setInterval(async () => {
      try {
        const response = await fetch(baseURL + 'admin/checkSession');
        const result = await response.json();
        
        if (!result.valid) {
          window.location.href = baseURL + 'admin/login';
        }
      } catch (error) {
        console.error('Session check failed:', error);
      }
    }, 30000);
  </script>
</body>
</html>
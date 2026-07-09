chrome.runtime.onMessageExternal.addListener((message, sender, sendResponse) => {
  if (message.type === 'NOMILK_CONNECT' && message.token) {
    chrome.storage.local.set({ apiToken: message.token }, () => {
      sendResponse({ success: true });
    });
    return true; // keep channel open for async response
  }
});

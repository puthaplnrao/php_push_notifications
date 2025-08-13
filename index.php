<!DOCTYPE html>
<html>

<head>
  <title>Push Test</title>
</head>

<body>
  <h2>Enable Push Notifications</h2>
  <button onclick="subscribeUser()">Subscribe</button>

  <script>
    async function subscribeUser() {
      const registration = await navigator.serviceWorker.register('sw.js');
      const subscription = await registration.pushManager.subscribe({
        userVisibleOnly: true,
        applicationServerKey: urlBase64ToUint8Array('BFycoK_mSqhgvBFWxeByM4TXnjj4kWHcI-ODyHNXYcxy25z8SpGTjkTsfUo6YSqY3TtHDO_qBeJZztITj-qfbl4')
      });

      // Send subscription to server
      await fetch('save-subscription.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify(subscription)
      });
    }

    // Helper function
    function urlBase64ToUint8Array(base64String) {
      const padding = '='.repeat((4 - base64String.length % 4) % 4);
      const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
      const rawData = window.atob(base64);
      return Uint8Array.from([...rawData].map(char => char.charCodeAt(0)));
    }
  </script>
</body>

</html>
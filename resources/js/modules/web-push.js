const webPushControls = document.querySelector('[data-webpush-controls]');
if (webPushControls) {
  const enablePushButton = webPushControls.querySelector('[data-webpush-enable]');
  const disablePushButton = webPushControls.querySelector('[data-webpush-disable]');
  const testPushButton = webPushControls.querySelector('[data-webpush-test]');
  const pushStatus = webPushControls.querySelector('[data-webpush-status]');
  const vapidPublicKey = webPushControls.dataset.publicKey;
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

  const setPushEnabled = (enabled) => {
    enablePushButton.hidden = enabled;
    disablePushButton.hidden = !enabled;
    testPushButton.hidden = !enabled;
  };

  const testPush = async () => {
    testPushButton.disabled = true;
    pushStatus.textContent = 'Mengirim notifikasi tes ke perangkat ini…';
    let timeoutId;
    let messageHandler;

    try {
      const registration = await navigator.serviceWorker.ready;
      await registration.update();

      if (registration.installing) {
        const installingWorker = registration.installing;
        await new Promise((resolve) => {
          const finishWhenReady = () => {
            if (installingWorker.state !== 'activated' && installingWorker.state !== 'redundant') return;

            installingWorker.removeEventListener('statechange', finishWhenReady);
            resolve();
          };

          installingWorker.addEventListener('statechange', finishWhenReady);
          finishWhenReady();
        });
      }

      const subscription = await registration.pushManager.getSubscription();

      if (!subscription) {
        throw new Error('Perangkat ini belum memiliki langganan push.');
      }

      const testId = crypto.randomUUID();
      const pushDeliveryConfirmation = new Promise((resolve) => {
        messageHandler = (event) => {
          if (!['devflow-push-test-shown', 'devflow-push-test-failed'].includes(event.data?.type)
            || event.data?.testId !== testId) return;

          window.navigator.serviceWorker.removeEventListener('message', messageHandler);
          window.clearTimeout(timeoutId);
          resolve(event.data.type);
        };

        window.navigator.serviceWorker.addEventListener('message', messageHandler);
        timeoutId = window.setTimeout(() => {
          window.navigator.serviceWorker.removeEventListener('message', messageHandler);
          resolve('timeout');
        }, 15000);
      });

      const response = await fetch(webPushControls.dataset.testUrl, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': csrfToken,
        },
        body: JSON.stringify({ endpoint: subscription.endpoint, test_id: testId }),
      });
      const result = await response.json();
      pushStatus.textContent = result.message || 'Server tidak memberikan status pengiriman.';

      if (!response.ok) return;

      const pushStatusResult = await pushDeliveryConfirmation;

      if (pushStatusResult === 'devflow-push-test-shown') {
        pushStatus.textContent = 'Notifikasi tes berhasil dikirim ke perangkat ini.';
      } else if (pushStatusResult === 'devflow-push-test-failed') {
        pushStatus.textContent = 'Browser menerima push, tetapi gagal menampilkan notifikasi. Periksa izin notifikasi browser.';
      } else {
        pushStatus.textContent = 'Server menerima tes, tetapi perangkat belum mengonfirmasi. Periksa izin notifikasi browser lalu coba lagi.';
      }
    } catch (error) {
      pushStatus.textContent = error instanceof Error
        ? error.message
        : 'Tidak dapat menghubungi server untuk mengirim tes push.';
    } finally {
      if (timeoutId) window.clearTimeout(timeoutId);
      if (messageHandler) window.navigator.serviceWorker.removeEventListener('message', messageHandler);
      testPushButton.disabled = false;
    }
  };

  const base64UrlToUint8Array = (value) => {
    const base64 = value.replace(/-/g, '+').replace(/_/g, '/');
    const paddedBase64 = base64 + '='.repeat((4 - (base64.length % 4)) % 4);
    const rawData = window.atob(paddedBase64);

    return Uint8Array.from(rawData, (character) => character.charCodeAt(0));
  };

  const saveSubscription = async (subscription) => {
    const response = await fetch(webPushControls.dataset.storeUrl, {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
      },
      body: JSON.stringify(subscription),
    });

    if (!response.ok) {
      throw new Error('DevFlow gagal menyimpan langganan push perangkat ini.');
    }
  };

  const checkPushSubscription = async () => {
    if (!('serviceWorker' in navigator) || !('PushManager' in window) || !('Notification' in window)) {
      pushStatus.textContent = 'Browser ini belum mendukung notifikasi push.';
      enablePushButton.disabled = true;

      return;
    }

    if (Notification.permission === 'denied') {
      pushStatus.textContent = 'Izin notifikasi diblokir. Izinkan notifikasi DevFlow di setelan browser.';

      return;
    }

    try {
      const registration = await navigator.serviceWorker.ready;
      const subscription = await registration.pushManager.getSubscription();

      if (subscription) {
        await saveSubscription(subscription.toJSON());
        setPushEnabled(true);
        pushStatus.textContent = 'Notifikasi aktif di perangkat ini.';

        return;
      }

      setPushEnabled(false);
      pushStatus.textContent = 'Notifikasi belum aktif di perangkat ini.';
    } catch {
      pushStatus.textContent = 'Status notifikasi tidak dapat diperiksa. Muat ulang halaman lalu coba lagi.';
    }
  };

  enablePushButton.addEventListener('click', async () => {
    enablePushButton.disabled = true;
    pushStatus.textContent = 'Meminta izin notifikasi…';

    try {
      const permission = await Notification.requestPermission();
      if (permission !== 'granted') {
        pushStatus.textContent = 'Izin belum diberikan. Izinkan notifikasi agar DevFlow dapat mengirim pengingat.';

        return;
      }

      const registration = await navigator.serviceWorker.ready;
      const subscription = await registration.pushManager.subscribe({
        userVisibleOnly: true,
        applicationServerKey: base64UrlToUint8Array(vapidPublicKey),
      });

      await saveSubscription(subscription.toJSON());
      setPushEnabled(true);
      pushStatus.textContent = 'Notifikasi aktif di perangkat ini.';
    } catch {
      pushStatus.textContent = 'Notifikasi gagal diaktifkan. Buka DevFlow melalui HTTPS dan periksa izin browser.';
    } finally {
      enablePushButton.disabled = false;
    }
  });

  disablePushButton.addEventListener('click', async () => {
    disablePushButton.disabled = true;

    try {
      const registration = await navigator.serviceWorker.ready;
      const subscription = await registration.pushManager.getSubscription();

      if (subscription) {
        const response = await fetch(webPushControls.dataset.deleteUrl, {
          method: 'DELETE',
          credentials: 'same-origin',
          headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
          },
          body: JSON.stringify({ endpoint: subscription.endpoint }),
        });

        if (!response.ok) {
          throw new Error('Subscription deletion failed.');
        }

        await subscription.unsubscribe();
      }

      setPushEnabled(false);
      pushStatus.textContent = 'Notifikasi dimatikan di perangkat ini.';
    } catch {
      pushStatus.textContent = 'Notifikasi gagal dimatikan. Coba lagi.';
    } finally {
      disablePushButton.disabled = false;
    }
  });

  testPushButton.addEventListener('click', testPush);

  checkPushSubscription();
}

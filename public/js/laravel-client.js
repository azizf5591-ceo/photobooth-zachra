function dataURLToBlob(dataURL) {
  const parts = dataURL.split(';base64,');
  const contentType = parts[0].split(':')[1];
  const raw = window.atob(parts[1]);
  const uInt8Array = new Uint8Array(raw.length);
  for (let i = 0; i < raw.length; ++i) {
    uInt8Array[i] = raw.charCodeAt(i);
  }
  return new Blob([uInt8Array], { type: contentType });
}

async function saveSessionToLaravel(sessionData) {
  try {
    const formData = new FormData();
    formData.append('session_code', sessionData.sessionCode.replace('#', '').trim());
    formData.append('frame_name', sessionData.frameName);
    formData.append('total_shots', sessionData.totalShots);
    formData.append('price', sessionData.price);
    formData.append('payment_method', sessionData.paymentMethod || 'qris');

    if (sessionData.fullFrameDataUrl) {
      formData.append('full_frame', dataURLToBlob(sessionData.fullFrameDataUrl), 'fullframe.png');
    }

    if (sessionData.gifDataUrl && sessionData.gifDataUrl.startsWith('data:image/gif')) {
      formData.append('gif_file', dataURLToBlob(sessionData.gifDataUrl), 'animasi.gif');
    }

    if (Array.isArray(sessionData.singlePhotos)) {
      sessionData.singlePhotos.forEach((photoUrl, idx) => {
        formData.append(`single_photos[${idx}]`, dataURLToBlob(photoUrl), `pose-${idx + 1}.jpg`);
      });
    }

    const response = await fetch(window.LARAVEL_CONFIG.storeSessionUrl, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': window.LARAVEL_CONFIG.csrfToken,
        'Accept': 'application/json'
      },
      body: formData
    });

    const result = await response.json();
    if (!result.success) return null;

    return {
      fullFrameUrl: result.session.full_frame_path,
      gifUrl: result.session.gif_path,
      singleUrls: result.session.single_photos_json || [],
      portalUrl: result.portal_url
    };
  } catch (err) {
    console.error('Error simpan ke Laravel:', err);
    return null;
  }
}

async function saveStudioSettingsToLaravel(studioName, customQrisDataUrl) {
  try {
    const formData = new FormData();
    formData.append('studio_name', studioName);

    if (customQrisDataUrl && customQrisDataUrl.startsWith('data:image')) {
      formData.append('custom_qris', dataURLToBlob(customQrisDataUrl), 'custom-qris.png');
    }

    const response = await fetch(window.LARAVEL_CONFIG.updateSettingsUrl, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': window.LARAVEL_CONFIG.csrfToken,
        'Accept': 'application/json'
      },
      body: formData
    });

    const result = await response.json();
    return result.success ? result.settings : null;
  } catch (err) {
    console.error('Error simpan pengaturan ke Laravel:', err);
    return null;
  }
}
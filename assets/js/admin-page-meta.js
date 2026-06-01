(function () {
  const rows = document.querySelectorAll('.cko-slider-image-row');
  const settings = window.ckoPageMeta || {};

  if (!rows.length || !window.wp || !window.wp.media) {
    return;
  }

  const chooseImageText = settings.chooseImage || 'Choose image';
  const replaceImageText = settings.replaceImage || 'Replace image';
  const useImageText = settings.useImage || 'Use this image';

  rows.forEach((row) => {
    const input = row.querySelector('.cko-slider-image-id');
    const preview = row.querySelector('.cko-slider-preview');
    const uploadButton = row.querySelector('.cko-slider-upload-button');
    const removeButton = row.querySelector('.cko-slider-remove-button');

    if (!input || !preview || !uploadButton || !removeButton) {
      return;
    }

    const setImage = (id, url) => {
      input.value = id ? String(id) : '';
      preview.replaceChildren();

      if (id && url) {
        const image = document.createElement('img');
        image.src = url;
        image.alt = '';
        image.style.display = 'block';
        image.style.maxWidth = '120px';
        image.style.height = 'auto';
        preview.appendChild(image);
      }

      row.classList.toggle('has-image', Boolean(id));
      removeButton.hidden = !id;
      uploadButton.textContent = id ? replaceImageText : chooseImageText;
    };

    uploadButton.addEventListener('click', (event) => {
      event.preventDefault();

      const frame = window.wp.media({
        title: chooseImageText,
        button: {
          text: useImageText,
        },
        library: {
          type: 'image',
        },
        multiple: false,
      });

      frame.on('select', () => {
        const attachment = frame.state().get('selection').first().toJSON();
        const thumbnail = attachment.sizes?.thumbnail?.url || attachment.url;
        setImage(attachment.id, thumbnail);
      });

      frame.open();
    });

    removeButton.addEventListener('click', (event) => {
      event.preventDefault();
      setImage('', '');
    });
  });
})();

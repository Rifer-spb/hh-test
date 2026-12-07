const functionService = {
  copy (str) {
    const tmp   = document.createElement('INPUT'), // Создаём новый текстовой input
      focus = document.activeElement; // Получаем ссылку на элемент в фокусе (чтобы не терять фокус)
    tmp.value = str; // Временному input вставляем текст для копирования
    document.body.appendChild(tmp); // Вставляем input в DOM
    tmp.select(); // Выделяем весь текст в input
    document.execCommand('copy'); // Магия! Копирует в буфер выделенный текст (см. команду выше)
    document.body.removeChild(tmp); // Удаляем временный input
    focus.focus(); // Возвращаем фокус туда, где был
  },
  formatBytes(bytes, ext = true, decimals = 2) {
    if (bytes === 0) {
      return 0;
    }
    const k = 1024;
    const dm = decimals < 0 ? 0 : decimals;
    const sizes = ['байт', 'кб', 'мб', 'гб', 'TB', 'PB', 'EB', 'ZB', 'YB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    if(ext) {
      return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
    } else {
      return parseFloat((bytes / Math.pow(k, i)).toFixed(dm));
    }
  },
  formatBytesToMegabytes(bytes, typeName = false, decimals = 1) {
    if (bytes === 0) {
      return 0;
    }
    const k = 1024;
    let p = 100;
    if(bytes>1000000) {
      p=1000;
    }
    if(typeName) {
      return ((bytes/k)/p).toFixed(decimals) + ' мб';
    } else {
      return ((bytes/k)/p).toFixed(decimals);
    }
  },
  getFileExtensionByName(name) {
    return name.split('.').pop();
  },
  bytesToMegabytes(bytes) {
    return bytes/(1024*1024);
  },
  saveFile(base64,mimeType,filename = null) {
    fetch("data:"+mimeType+";base64," + base64)
      .then(response => response.blob())
      .then(blob => {
        const url = window.URL.createObjectURL(blob, {
            type: mimeType
          }),
          link = window.document.createElement("a");
        link.href = url;
        if(filename) {
          link.download = filename;
        }
        link.target = '_blank';
        link.click();
        window.URL.revokeObjectURL(url);
      });
  },
};

export default functionService

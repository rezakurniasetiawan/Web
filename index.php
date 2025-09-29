<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Sobat Pedia Indonesia</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* Membuat canvas responsif */
    #canvas {
      width: 100%;
      height: auto;
      max-width: 720px;
      border-radius: 12px;
      border: 1px solid #374151;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.4);
      touch-action: none;
      background: #fff;
      display: block;
    }

    /* small helpers */
    input[type="range"] {
      -webkit-appearance: none;
      height: 6px;
      background: #2d3748;
      border-radius: 6px;
    }
  </style>
</head>

<body class="flex flex-col md:flex-row h-screen bg-black text-gray-200 font-sans">

  <button id="sidebarToggleBtn"
    class="fixed top-4 left-4 z-50 p-2 bg-zinc-800 rounded-md md:hidden hover:bg-zinc-700">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24"
      stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
    </svg>
  </button>

  <div id="sidebarOverlay" class="fixed inset-0 bg-black/60 z-30 hidden md:hidden"></div>

  <div id="sidebar"
    class="fixed md:static top-0 left-0 h-full w-80 md:w-96 bg-zinc-900 p-6 overflow-y-auto border-r border-zinc-800 flex flex-col space-y-5 transform -translate-x-full md:translate-x-0 transition-transform duration-300 z-40">

    <div class="flex justify-center">
      <img src="Logo.jpg" alt="Logo" class="w-80 h-30 object-cover rounded-[12px] mb-4">
    </div>

    <div>
      <label class="block text-sm font-semibold mb-1">Tambah Gambar</label>
      <input type="file" id="bgFile" accept="image/*" multiple
        class="w-full border border-zinc-700 rounded-lg p-2 text-sm bg-zinc-800 mb-2">
    </div>
    <div class="mb-4">
      <label class="block text-sm font-semibold mb-1">Gambar Tersimpan</label>
      <div id="imageList" class="flex flex-col gap-2 max-h-64 overflow-y-auto"></div>
    </div>

    <div>
      <label class="block text-sm font-semibold mb-1">Tambah Shape Rounded</label>
      <button id="addShapeBtn" class="w-full bg-red-600 py-2 rounded-lg hover:bg-red-700 mb-2">➕ Tambah
        Shape</button>
      <div id="shapeList" class="flex flex-col gap-2"></div>
      <p class="text-xs text-zinc-400 mt-1">Klik shape pada canvas untuk pilih. Drag untuk pindah shape. Jika
        shape
        berisi gambar, klik & drag untuk mengatur posisi gambar di dalam shape.</p>
    </div>

    <div>
      <label class="block text-sm font-semibold mb-1">Teks Overlay</label>
      <textarea id="newText" rows="4" placeholder="Ketik teks di sini"
        class="w-full border border-zinc-700 rounded-lg p-2 text-sm bg-zinc-800 mb-2"></textarea>
      <div class="flex items-center gap-2 mb-2">
        <input type="color" id="textColor" value="#000000" class="w-10 h-10 p-1 rounded cursor-pointer">
        <select id="fontFamily" class="flex-1 border border-zinc-700 rounded-lg p-2 text-sm bg-zinc-800">
          <option value="Arial">Arial</option>
          <option value="Verdana">Verdana</option>
          <option value="Georgia">Georgia</option>
          <option value="Courier New">Courier New</option>
          <option value="Tahoma">Tahoma</option>
        </select>
      </div>
      <div class="flex items-center gap-3 mb-3">
        <label class="text-sm">Ukuran Teks</label>
        <input type="range" id="fontSize" min="12" max="72" step="2" value="28" class="flex-1 accent-blue-500">
      </div>
    </div>

    <div>
      <label class="block font-semibold mb-1 text-sm">Posisi Teks</label>
      <input type="range" id="textOffset" min="-0.8" max="1" step="0.05" value="-0.8"
        class="w-full accent-blue-500">
    </div>

    <hr class="my-4 border-zinc-700">

    <button id="downloadBtn" class="w-full bg-indigo-600 py-2 rounded-lg hover:bg-indigo-700 transition mb-2">⬇️
      Download PNG</button>
    <button id="clearBtn" class="w-full bg-red-600 py-2 rounded-lg hover:bg-red-700 transition">🗑️ Clear
      Semua</button>
  </div>

  <div class="flex-1 flex flex-col items-center justify-center p-6 overflow-auto">
    <div class="bg-zinc-950 border border-zinc-800 rounded-xl shadow-2xl p-4 mb-4 w-full max-w-[720px]">
      <canvas id="canvas" width="720" height="720"></canvas>
    </div>
  </div>

  <script>
    // --- PENAMBAHAN BARU: Kontrol Sidebar ---
    const sidebar = document.getElementById('sidebar');
    const sidebarToggleBtn = document.getElementById('sidebarToggleBtn');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    // Fungsi untuk membuka sidebar
    const openSidebar = () => {
      sidebar.classList.remove('-translate-x-full');
      sidebarOverlay.classList.remove('hidden');
    };

    // Fungsi untuk menutup sidebar
    const closeSidebar = () => {
      sidebar.classList.add('-translate-x-full');
      sidebarOverlay.classList.add('hidden');
    };

    // Event listener untuk tombol toggle
    sidebarToggleBtn.addEventListener('click', (e) => {
      e.stopPropagation(); // Mencegah event bubble up
      if (sidebar.classList.contains('-translate-x-full')) {
        openSidebar();
      } else {
        closeSidebar();
      }
    });

    // Event listener untuk overlay (menutup sidebar saat diklik)
    sidebarOverlay.addEventListener('click', closeSidebar);
    // --- AKHIR PENAMBAHAN BARU ---


    // DOM (Kode Asli)
    const canvas = document.getElementById('canvas');
    const ctx = canvas.getContext('2d');
    const bgFile = document.getElementById('bgFile');
    const imageList = document.getElementById('imageList');
    const addShapeBtn = document.getElementById('addShapeBtn');
    const shapeList = document.getElementById('shapeList');
    const downloadBtn = document.getElementById('downloadBtn');
    const clearBtn = document.getElementById('clearBtn');
    const newTextInput = document.getElementById('newText');
    const textOffsetSlider = document.getElementById('textOffset');
    const colorInput = document.getElementById('textColor');
    const fontFamilySelect = document.getElementById('fontFamily');
    const fontSizeSlider = document.getElementById('fontSize');

    // State (Kode Asli)
    let canvasSize = 720;
    let bgImages = []; // {img, offsetX, offsetY, scale}
    let shapes = []; // {id, cx, cy, w, h, color, img, imgX, imgY, imgW, imgH}
    let textObj = null;
    let textOffset = parseFloat(textOffsetSlider.value);

    const templateImage = new Image();
    templateImage.src = 'TemplateSb.png';
    templateImage.onload = () => render();

    // helpers (Kode Asli)
    function fitImageToCanvas(img, size) {
      const cw = size,
        ch = size;
      const iw = img.width,
        ih = img.height;
      const scale = Math.max(cw / iw, ch / ih);
      const dw = iw * scale,
        dh = ih * scale;
      const dx = (cw - dw) / 2,
        dy = (ch - dh) / 2;
      return {
        dw,
        dh,
        dx,
        dy
      };
    }

    function isPointInEllipse(px, py, cx, cy, rx, ry) {
      const dx = px - cx,
        dy = py - cy;
      return ((dx * dx) / (rx * rx) + (dy * dy) / (ry * ry)) <= 1;
    }

    // text drawing (kept from original)
    function drawText(ctx, textObj, boxX, boxY, boxW, boxH, offset = 0, scaleFactor = 1) {
      if (!textObj) return;
      const scaledSize = textObj.size * scaleFactor;
      ctx.font = `bold ${scaledSize}px ${textObj.font}`;
      ctx.textAlign = 'center';
      ctx.textBaseline = 'top';
      ctx.fillStyle = textObj.color;

      const paragraphs = textObj.text.split('\n');
      const maxWidth = boxW;
      const lines = [];
      for (let p = 0; p < paragraphs.length; p++) {
        const words = paragraphs[p].split(' ').filter(Boolean);
        let line = '';
        for (let n = 0; n < words.length; n++) {
          const testLine = (line ? line + ' ' : '') + words[n];
          if (ctx.measureText(testLine).width > maxWidth && line) {
            lines.push(line.trim());
            line = words[n];
          } else {
            line = testLine;
          }
        }
        if (line) lines.push(line.trim());
        if (p < paragraphs.length - 1) lines.push('');
      }
      const lineHeight = scaledSize * 1.3;
      let y = boxY + boxH * offset;
      for (let i = 0; i < lines.length; i++) {
        const l = lines[i];
        if (l === '') {
          y += lineHeight;
          continue;
        }
        ctx.fillText(l, boxX + boxW / 2, y);
        y += lineHeight;
      }
    }

    /**
     * renderCanvas
     * - ctx: context to draw to
     * - size: target pixel size (use canvasSize for preview, 1080 for export)
     *
     * Important: shapes, bgImages and their stored coordinates are kept in *canvasSize* space.
     * When drawing to a different size, scale positions and sizes by (size / canvasSize).
     */
    function renderCanvas(ctx, size = canvasSize) {
      const scale = size / canvasSize;
      ctx.clearRect(0, 0, size, size);
      ctx.fillStyle = '#fff';
      ctx.fillRect(0, 0, size, size);

      // draw bg images (fit per-target size but keep user offsets scaled)
      bgImages.forEach(imgObj => {
        // compute fit for the target size
        const f = fitImageToCanvas(imgObj.img, size);
        // imgObj.offsetX/Y are stored in canvas-space => scale them
        const ox = f.dx + imgObj.offsetX * scale;
        const oy = f.dy + imgObj.offsetY * scale;
        ctx.drawImage(
          imgObj.img,
          ox,
          oy,
          f.dw * imgObj.scale,
          f.dh * imgObj.scale
        );
      });

      // draw shapes (ellipse centered at cx,cy) -> scale positions/sizes
      shapes.forEach(s => {
        const scx = s.cx * scale;
        const scy = s.cy * scale;
        const sw = s.w * scale;
        const sh = s.h * scale;

        ctx.save();
        ctx.beginPath();
        ctx.ellipse(scx, scy, sw / 2, sh / 2, 0, 0, Math.PI * 2);
        ctx.closePath();

        if (s.img) {
          ctx.clip();
          // Draw image with COVER behavior but using s.imgX/s.imgY/s.imgW/s.imgH which are stored in canvas-space -> scale them
          const simgX = s.imgX * scale;
          const simgY = s.imgY * scale;
          const simgW = s.imgW * scale;
          const simgH = s.imgH * scale;

          // If the stored imgW/imgH are 0 (safety), compute cover on the fly
          if (!simgW || !simgH) {
            // fallback: cover the ellipse area
            const scaleCover = Math.max(sw / s.img.width, sh / s.img.height);
            const dw = s.img.width * scaleCover;
            const dh = s.img.height * scaleCover;
            const dx = scx - dw / 2;
            const dy = scy - dh / 2;
            ctx.drawImage(s.img, dx, dy, dw, dh);
          } else {
            ctx.drawImage(s.img, simgX, simgY, simgW, simgH);
          }
        } else {
          ctx.fillStyle = s.color;
          ctx.fill();
        }
        ctx.restore();

        // stroke merah tebal di luar clip
        ctx.beginPath();
        ctx.ellipse(scx, scy, sw / 2, sh / 2, 0, 0, Math.PI * 2);
        ctx.lineWidth = 6 * scale; // scale line width too so stroke looks consistent in exports
        ctx.strokeStyle = 'red';
        ctx.stroke();
      });

      // template overlay (scale)
      if (templateImage && templateImage.complete) {
        ctx.drawImage(templateImage, 0, 0, size, size);
      }

      // draw text overlay (scale)
      if (textObj) {
        const boxX = size * 0.05;
        const boxY = size * 0.75;
        const boxW = size * 0.9;
        const boxH = size * 0.2;
        const scaleFactor = size / canvasSize;
        drawText(ctx, textObj, boxX, boxY, boxW, boxH, textOffset, scaleFactor);
      }
    }

    function render() {
      renderCanvas(ctx, canvasSize);
    }

    // create a shape item in sidebar (controls)
    function addShapeItem(shape) {
      const div = document.createElement('div');
      div.className = 'flex flex-col gap-2 p-2 bg-zinc-800 rounded';

      // teks tombol tergantung kondisi
      const btnLabel = shape.img ? "Ganti Gambar" : "Tambahkan Gambar";

      div.innerHTML = `
        <div class="flex items-center gap-2 mb-2">
          <label class="text-xs w-16">Ukuran</label>
          <input type="range" min="50" max="500" value="${shape.w}" class="flex-1 shapeSize">
        </div>

        <canvas class="shapePreview self-center" width="80" height="80" style="border-radius:8px;background:#000"></canvas>

        <div class="flex gap-2 mb-2">
          <input type="file" accept="image/*" class="shapeImgInput text-xs hidden">
          <button class="flex-1 bg-blue-600 py-1 rounded text-sm changeShapeImgBtn">${btnLabel}</button>
          <button class="flex-1 bg-red-600 py-1 rounded text-sm removeShapeBtn">Hapus Shape</button>
        </div>

        <div class="flex gap-2">
          <button class="flex-1 bg-yellow-600 py-1 rounded text-sm removeShapeImgBtn ${shape.img ? '' : 'hidden'}">Hapus Gambar</button>
        </div>
      `;

      const sizeSlider = div.querySelector('.shapeSize');
      const imgInput = div.querySelector('.shapeImgInput');
      const changeBtn = div.querySelector('.changeShapeImgBtn');
      const removeBtn = div.querySelector('.removeShapeBtn');
      const removeImgBtn = div.querySelector('.removeShapeImgBtn');
      const previewCanvas = div.querySelector('.shapePreview');
      const pctx = previewCanvas.getContext('2d');

      // preview render (mimic canvas clipping and cover)
      function renderPreview() {
        pctx.clearRect(0, 0, previewCanvas.width, previewCanvas.height);
        const pw = previewCanvas.width,
          ph = previewCanvas.height;
        pctx.save();
        pctx.beginPath();
        pctx.ellipse(pw / 2, ph / 2, pw * 0.45, ph * 0.45, 0, 0, Math.PI * 2);
        pctx.closePath();
        if (shape.img) {
          pctx.clip();
          // Compute cover: we will draw scaled version to fill preview
          const scaleCover = Math.max((pw) / shape.img.width, (ph) / shape.img.height);
          const dw = shape.img.width * scaleCover;
          const dh = shape.img.height * scaleCover;
          const dx = pw / 2 - dw / 2;
          const dy = ph / 2 - dh / 2;
          pctx.drawImage(shape.img, dx, dy, dw, dh);
        } else {
          pctx.fillStyle = shape.color || 'red';
          pctx.fill();
        }
        pctx.restore();

        // stroke
        pctx.beginPath();
        pctx.ellipse(pw / 2, ph / 2, pw * 0.45, ph * 0.45, 0, 0, Math.PI * 2);
        pctx.lineWidth = 3;
        pctx.strokeStyle = 'red';
        pctx.stroke();
      }

      renderPreview();

      sizeSlider.addEventListener('input', e => {
        shape.w = parseInt(e.target.value);
        shape.h = parseInt(e.target.value);
        // recenter/resize image to cover after size change
        if (shape.img) centerImageInShape(shape);
        render();
        renderPreview();
      });

      // tombol Tambahkan/Ganti
      changeBtn.addEventListener('click', () => {
        imgInput.click();
      });

      imgInput.addEventListener('change', e => {
        const file = e.target.files[0];
        if (!file) return;
        const img = new Image();
        img.onload = () => {
          shape.img = img;
          // ensure cover behavior and set internal image box values (in canvas-space)
          const scale = Math.max(shape.w / img.width, shape.h / img.height);
          shape.imgW = img.width * scale;
          shape.imgH = img.height * scale;
          // center the image relative to shape center
          shape.imgX = shape.cx - shape.imgW / 2;
          shape.imgY = shape.cy - shape.imgH / 2;

          // update UI
          changeBtn.textContent = "Ganti Gambar";
          removeImgBtn.classList.remove('hidden');
          render();
          renderPreview();
        };
        img.src = URL.createObjectURL(file);
      });

      // hapus gambar
      removeImgBtn.addEventListener('click', () => {
        shape.img = null;
        shape.imgX = 0;
        shape.imgY = 0;
        shape.imgW = 0;
        shape.imgH = 0;

        // update tombol jadi "Tambahkan Gambar"
        changeBtn.textContent = "Tambahkan Gambar";
        removeImgBtn.classList.add('hidden');
        render();
        renderPreview();
      });

      removeBtn.addEventListener('click', () => {
        shapes = shapes.filter(s => s !== shape);
        div.remove();
        render();
      });

      shapeList.appendChild(div);
    }

    // center image inside shape helper (keeps cover and centers)
    function centerImageInShape(shape) {
      if (!shape.img) return;
      const scale = Math.max(shape.w / shape.img.width, shape.h / shape.img.height);
      shape.imgW = shape.img.width * scale;
      shape.imgH = shape.img.height * scale;
      shape.imgX = shape.cx - shape.imgW / 2;
      shape.imgY = shape.cy - shape.imgH / 2;
    }

    // Add Shape button
    addShapeBtn.addEventListener('click', () => {
      const id = Date.now();
      const shape = {
        id,
        cx: 200,
        cy: 200,
        w: 150,
        h: 150,
        color: 'red',
        img: null,
        imgX: 0,
        imgY: 0,
        imgW: 0,
        imgH: 0
      };
      shapes.push(shape);
      addShapeItem(shape);
      render();
    });

    // background images upload and list
    bgFile.addEventListener('change', e => {
      Array.from(e.target.files).forEach(f => {
        const img = new Image();
        img.onload = () => {
          // hitung posisi awal biar sesuai canvas
          const fData = fitImageToCanvas(img, canvasSize);
          const imgObj = {
            img,
            offsetX: fData.dx, // simpan posisi di ruang canvas (canvasSize)
            offsetY: fData.dy,
            scale: 1
          };
          bgImages.push(imgObj);
          addBgImageItem(imgObj);
          render();
        };
        img.src = URL.createObjectURL(f);
      });
    });

    function addBgImageItem(imgObj) {
      const div = document.createElement('div');
      div.className = 'flex items-center gap-2 p-1 bg-zinc-800 rounded';
      div.innerHTML = `
        <span class="flex-1 truncate">${(imgObj.img.src || 'image').split('/').pop()}</span>
        <input title="Scale" type="range" min="0.1" max="3" step="0.05" value="${imgObj.scale}" class="w-20 scaleSlider">
        <button class="bg-blue-600 px-2 rounded text-sm duplicateBtn">Duplikat</button>
        <button class="bg-red-600 px-2 rounded text-sm removeBtn">Hapus</button>`;
      const slider = div.querySelector('.scaleSlider');
      const duplicateBtn = div.querySelector('.duplicateBtn');
      const removeBtn = div.querySelector('.removeBtn');

      slider.addEventListener('input', e => {
        imgObj.scale = parseFloat(e.target.value);
        render();
      });
      removeBtn.addEventListener('click', () => {
        bgImages = bgImages.filter(i => i !== imgObj);
        div.remove();
        render();
      });
      duplicateBtn.addEventListener('click', () => {
        const newImgObj = {
          img: imgObj.img,
          offsetX: imgObj.offsetX + 20,
          offsetY: imgObj.offsetY + 20,
          scale: imgObj.scale
        };
        bgImages.push(newImgObj);
        addBgImageItem(newImgObj);
        render();
      });

      imageList.appendChild(div);
    }

    // Mouse interactions: support dragging shape, dragging image inside shape, and dragging background images
    let activeShape = null;
    let draggingShape = false;
    let draggingImage = false;
    let dragOffset = {
      x: 0,
      y: 0
    };

    let activeBgIndex = null;
    let draggingBg = false;
    let bgDragStart = {
      x: 0,
      y: 0
    };

    canvas.addEventListener('mousedown', (e) => {
      const rect = canvas.getBoundingClientRect();
      const px = (e.clientX - rect.left) * (canvas.width / rect.width);
      const py = (e.clientY - rect.top) * (canvas.height / rect.height);

      // 1) check shapes top-down
      for (let i = shapes.length - 1; i >= 0; i--) {
        const s = shapes[i];
        const rx = s.w / 2,
          ry = s.h / 2;
        if (isPointInEllipse(px, py, s.cx, s.cy, rx, ry)) {
          activeShape = s;
          // if shape has image and point is inside image rect -> drag image
          if (s.img && px >= s.imgX && px <= s.imgX + s.imgW && py >= s.imgY && py <= s.imgY + s.imgH) {
            draggingImage = true;
            dragOffset.x = px - s.imgX;
            dragOffset.y = py - s.imgY;
          } else {
            // drag whole shape (center)
            draggingShape = true;
            dragOffset.x = px - s.cx;
            dragOffset.y = py - s.cy;
          }
          // bring shape to top (z-order)
          shapes.splice(i, 1);
          shapes.push(s);
          render();
          return;
        }
      }

      // 2) check background images top-down (last is top)
      for (let i = bgImages.length - 1; i >= 0; i--) {
        const imgObj = bgImages[i];
        const f = fitImageToCanvas(imgObj.img, canvasSize); // compute for canvasSize coords
        const x1 = f.dx + imgObj.offsetX;
        const y1 = f.dy + imgObj.offsetY;
        const x2 = x1 + f.dw * imgObj.scale;
        const y2 = y1 + f.dh * imgObj.scale;
        if (px >= x1 && px <= x2 && py >= y1 && py <= y2) {
          activeBgIndex = i;
          draggingBg = true;
          bgDragStart.x = px - imgObj.offsetX;
          bgDragStart.y = py - imgObj.offsetY;
          // bring to top
          bgImages.splice(i, 1);
          bgImages.push(imgObj);
          renderImageListUI();
          render();
          return;
        }
      }

      // nothing selected
      activeShape = null;
      activeBgIndex = null;
    });

    canvas.addEventListener('mousemove', (e) => {
      const rect = canvas.getBoundingClientRect();
      const px = (e.clientX - rect.left) * (canvas.width / rect.width);
      const py = (e.clientY - rect.top) * (canvas.height / rect.height);

      if (draggingShape && activeShape) {
        const prevCx = activeShape.cx,
          prevCy = activeShape.cy;
        activeShape.cx = px - dragOffset.x;
        activeShape.cy = py - dragOffset.y;
        // move image together (delta)
        const dx = activeShape.cx - prevCx;
        const dy = activeShape.cy - prevCy;
        if (activeShape.img) {
          activeShape.imgX += dx;
          activeShape.imgY += dy;
        }
        render();
      } else if (draggingImage && activeShape) {
        activeShape.imgX = px - dragOffset.x;
        activeShape.imgY = py - dragOffset.y;
        // clamp so image still covers the shape (prevent empty gap)
        const clampXMin = activeShape.cx - activeShape.imgW + activeShape.w / 2;
        const clampXMax = activeShape.cx - activeShape.w / 2;
        activeShape.imgX = Math.max(Math.min(activeShape.imgX, clampXMax), clampXMin);
        const clampYMin = activeShape.cy - activeShape.imgH + activeShape.h / 2;
        const clampYMax = activeShape.cy - activeShape.h / 2;
        activeShape.imgY = Math.max(Math.min(activeShape.imgY, clampYMax), clampYMin);
        render();
      } else if (draggingBg && activeBgIndex !== null) {
        const imgObj = bgImages[activeBgIndex];
        imgObj.offsetX = px - bgDragStart.x;
        imgObj.offsetY = py - bgDragStart.y;
        render();
      }
    });

    window.addEventListener('mouseup', () => {
      draggingShape = false;
      draggingImage = false;
      activeShape = null;
      draggingBg = false;
      activeBgIndex = null;
    });

    // Touch support (basic)
    canvas.addEventListener('touchstart', (ev) => {
      const t = ev.changedTouches[0];
      const rect = canvas.getBoundingClientRect();
      const px = (t.clientX - rect.left) * (canvas.width / rect.width);
      const py = (t.clientY - rect.top) * (canvas.height / rect.height);

      for (let i = shapes.length - 1; i >= 0; i--) {
        const s = shapes[i];
        if (isPointInEllipse(px, py, s.cx, s.cy, s.w / 2, s.h / 2)) {
          activeShape = s;
          if (s.img && px >= s.imgX && px <= s.imgX + s.imgW && py >= s.imgY && py <= s.imgY + s.imgH) {
            draggingImage = true;
            dragOffset.x = px - s.imgX;
            dragOffset.y = py - s.imgY;
          } else {
            draggingShape = true;
            dragOffset.x = px - s.cx;
            dragOffset.y = py - s.cy;
          }
          shapes.splice(i, 1);
          shapes.push(s);
          ev.preventDefault();
          render();
          return;
        }
      }

      for (let i = bgImages.length - 1; i >= 0; i--) {
        const imgObj = bgImages[i];
        const f = fitImageToCanvas(imgObj.img, canvasSize);
        const x1 = f.dx + imgObj.offsetX;
        const y1 = f.dy + imgObj.offsetY;
        const x2 = x1 + f.dw * imgObj.scale;
        const y2 = y1 + f.dh * imgObj.scale;
        if (px >= x1 && px <= x2 && py >= y1 && py <= y2) {
          activeBgIndex = i;
          draggingBg = true;
          bgDragStart.x = px - imgObj.offsetX;
          bgDragStart.y = py - imgObj.offsetY;
          bgImages.splice(i, 1);
          bgImages.push(imgObj);
          renderImageListUI();
          render();
          ev.preventDefault();
          return;
        }
      }
    }, {
      passive: false
    });

    canvas.addEventListener('touchmove', (ev) => {
      if (!draggingShape && !draggingImage && !draggingBg) return;
      const t = ev.changedTouches[0];
      const rect = canvas.getBoundingClientRect();
      const px = (t.clientX - rect.left) * (canvas.width / rect.width);
      const py = (t.clientY - rect.top) * (canvas.height / rect.height);

      if (draggingShape && activeShape) {
        const prevCx = activeShape.cx,
          prevCy = activeShape.cy;
        activeShape.cx = px - dragOffset.x;
        activeShape.cy = py - dragOffset.y;
        const dx = activeShape.cx - prevCx,
          dy = activeShape.cy - prevCy;
        if (activeShape.img) {
          activeShape.imgX += dx;
          activeShape.imgY += dy;
        }
        render();
      } else if (draggingImage && activeShape) {
        activeShape.imgX = px - dragOffset.x;
        activeShape.imgY = py - dragOffset.y;
        const clampXMin = activeShape.cx - activeShape.imgW + activeShape.w / 2;
        const clampXMax = activeShape.cx - activeShape.w / 2;
        activeShape.imgX = Math.max(Math.min(activeShape.imgX, clampXMax), clampXMin);
        const clampYMin = activeShape.cy - activeShape.imgH + activeShape.h / 2;
        const clampYMax = activeShape.cy - activeShape.h / 2;
        activeShape.imgY = Math.max(Math.min(activeShape.imgY, clampYMax), clampYMin);
        render();
      } else if (draggingBg && activeBgIndex !== null) {
        const imgObj = bgImages[activeBgIndex];
        imgObj.offsetX = px - bgDragStart.x;
        imgObj.offsetY = py - bgDragStart.y;
        render();
      }
      ev.preventDefault();
    }, {
      passive: false
    });

    window.addEventListener('touchend', () => {
      draggingShape = false;
      draggingImage = false;
      activeShape = null;
      draggingBg = false;
      activeBgIndex = null;
    });

    // helper: re-render image list UI (simple way to keep order consistent)
    function renderImageListUI() {
      imageList.innerHTML = '';
      bgImages.forEach(imgObj => {
        addBgImageItem(imgObj);
      });
    }

    // Text events
    function updateTextObj() {
      const val = newTextInput.value;
      if (!val || !val.trim()) {
        textObj = null;
        render();
        return;
      }
      textObj = {
        text: val,
        size: parseInt(fontSizeSlider.value),
        color: colorInput.value,
        font: fontFamilySelect.value
      };
      render();
    }
    newTextInput.addEventListener('input', updateTextObj);
    fontSizeSlider.addEventListener('input', updateTextObj);
    colorInput.addEventListener('input', updateTextObj);
    fontFamilySelect.addEventListener('change', updateTextObj);
    textOffsetSlider.addEventListener('input', e => {
      textOffset = parseFloat(e.target.value);
      render();
    });

    // Clear
    clearBtn.addEventListener('click', () => {
      if (!confirm('Hapus semua teks, gambar, dan shape?')) return;
      textObj = null;
      bgImages = [];
      shapes = [];
      imageList.innerHTML = '';
      shapeList.innerHTML = '';
      render();
    });

    // Download (export to 1080) -> uses scaled renderCanvas
    downloadBtn.addEventListener('click', () => {
      const offCanvas = document.createElement('canvas');
      const out = 1080;
      offCanvas.width = out;
      offCanvas.height = out;
      renderCanvas(offCanvas.getContext('2d'), out);
      const a = document.createElement('a');
      a.href = offCanvas.toDataURL('image/png');
      a.download = 'composed_' + Date.now() + '.png';
      a.click();
    });

    // Paste image support (keeps original behaviour)
    document.addEventListener('paste', (e) => {
      if (e.clipboardData && e.clipboardData.items) {
        for (let i = 0; i < e.clipboardData.items.length; i++) {
          const item = e.clipboardData.items[i];
          if (item.type.indexOf('image') !== -1) {
            const file = item.getAsFile();
            const img = new Image();
            img.onload = () => {
              // position initial sesuai fit on canvas preview
              const fData = fitImageToCanvas(img, canvasSize);
              const imgObj = {
                img,
                offsetX: fData.dx,
                offsetY: fData.dy,
                scale: 1
              };
              bgImages.push(imgObj);
              addBgImageItem(imgObj);
              render();
            };
            img.src = URL.createObjectURL(file);
          }
        }
      }
    });

    // initial render
    render();
  </script>
</body>

</html>
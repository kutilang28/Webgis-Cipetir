'use strict';

(function () {
  var Marzipano = window.Marzipano;
  var bowser = window.bowser;
  var screenfull = window.screenfull;
  var data = window.APP_DATA;

  if (!Marzipano || !data || !Array.isArray(data.scenes) || data.scenes.length === 0) {
    return;
  }

  var STORAGE_KEY = 'cipetir_vt_scene';
  var panoElement = document.getElementById('pano');
  var loaderElement = document.getElementById('loader');
  var sceneTitleElement = document.getElementById('scene-title');
  var sceneCounterElement = document.getElementById('scene-counter');
  var drawerElement = document.getElementById('scene-drawer');
  var drawerSearchElement = document.getElementById('drawer-search');
  var sceneListElement = document.getElementById('scene-list');
  var autorotateBtn = document.getElementById('btn-autorotate');
  var autorotateLabel = document.getElementById('ar-label');
  var fullscreenBtn = document.getElementById('btn-full');
  var fullscreenLabel = document.getElementById('fs-label');

  // Detect embedded iframe mode to prevent overlapping portal navbar/controls.
  try {
    if (window.self !== window.top) {
      document.body.classList.add('in-iframe');
    }
  } catch (e) {
    document.body.classList.add('in-iframe');
  }

  // Detect desktop vs mobile mode (used by hotspot CSS).
  if (window.matchMedia) {
    var mql = matchMedia('(max-width: 640px), (max-height: 500px)');
    var setMode = function () {
      document.body.classList.toggle('mobile', mql.matches);
      document.body.classList.toggle('desktop', !mql.matches);
    };
    setMode();
    if (mql.addEventListener) {
      mql.addEventListener('change', setMode);
    } else if (mql.addListener) {
      mql.addListener(setMode);
    }
  } else {
    document.body.classList.add('desktop');
  }

  // Detect touch support (used by hotspot tooltips).
  document.body.classList.add('no-touch');
  window.addEventListener('touchstart', function () {
    document.body.classList.remove('no-touch');
    document.body.classList.add('touch');
  }, { passive: true });

  if (bowser && bowser.msie && parseFloat(bowser.version) < 11) {
    document.body.classList.add('tooltip-fallback');
  }

  // Initialize Marzipano Viewer.
  var viewer = new Marzipano.Viewer(panoElement, {
    controls: {
      mouseViewMode: (data.settings && data.settings.mouseViewMode) || 'drag'
    }
  });

  // Build scenes from data.js.
  var scenes = data.scenes.map(function (sceneData) {
    var urlPrefix = 'tiles';
    var source = Marzipano.ImageUrlSource.fromString(
      urlPrefix + '/' + sceneData.id + '/{z}/{f}/{y}/{x}.jpg',
      { cubeMapPreviewUrl: urlPrefix + '/' + sceneData.id + '/preview.jpg' }
    );
    var geometry = new Marzipano.CubeGeometry(sceneData.levels);
    var limiter = Marzipano.RectilinearView.limit.traditional(
      sceneData.faceSize,
      100 * Math.PI / 180,
      120 * Math.PI / 180
    );
    var view = new Marzipano.RectilinearView(sceneData.initialViewParameters, limiter);

    var scene = viewer.createScene({
      source: source,
      geometry: geometry,
      view: view,
      pinFirstLevel: true
    });

    (sceneData.linkHotspots || []).forEach(function (hotspot) {
      var element = createLinkHotspotElement(hotspot);
      scene.hotspotContainer().createHotspot(element, { yaw: hotspot.yaw, pitch: hotspot.pitch });
    });

    (sceneData.infoHotspots || []).forEach(function (hotspot) {
      var element = createInfoHotspotElement(hotspot);
      scene.hotspotContainer().createHotspot(element, { yaw: hotspot.yaw, pitch: hotspot.pitch });
    });

    return {
      data: sceneData,
      scene: scene,
      view: view
    };
  });

  var total = scenes.length;
  var currentSceneIndex = 0;
  var drawerOpen = window.innerWidth >= 768;
  var loaderHidden = false;
  var autorotateEnabled = Boolean(data.settings && data.settings.autorotateEnabled);

  var autorotate = Marzipano.autorotate({
    yawSpeed: 0.03,
    targetPitch: 0,
    targetFov: Math.PI / 2
  });

  function hideLoader() {
    if (loaderHidden || !loaderElement) return;
    loaderHidden = true;
    loaderElement.classList.add('hidden');
  }

  viewer.stage().addEventListener('renderComplete', function () {
    hideLoader();
  });
  setTimeout(hideLoader, 1500);

  // Restore last visited scene from localStorage if valid.
  try {
    var savedId = localStorage.getItem(STORAGE_KEY);
    if (savedId) {
      var savedIdx = scenes.findIndex(function (s) { return s.data.id === savedId; });
      if (savedIdx !== -1) {
        currentSceneIndex = savedIdx;
      }
    }
  } catch (e) {}

  function syncUI() {
    var active = scenes[currentSceneIndex];
    if (!active) return;

    var num = currentSceneIndex + 1;

    if (sceneTitleElement) sceneTitleElement.textContent = active.data.name;
    if (sceneCounterElement) sceneCounterElement.textContent = num + ' / ' + total;

    var buttons = document.querySelectorAll('.scene-btn');
    for (var i = 0; i < buttons.length; i++) {
      buttons[i].classList.toggle('active', buttons[i].dataset.id === active.data.id);
    }
  }

  function startAutorotate() {
    if (!autorotateEnabled) return;
    viewer.startMovement(autorotate);
    viewer.setIdleMovement(3000, autorotate);
  }

  function stopAutorotate() {
    viewer.stopMovement();
    viewer.setIdleMovement(Infinity);
  }

  function updateAutorotateUI() {
    if (!autorotateBtn) return;
    autorotateBtn.classList.toggle('active', autorotateEnabled);
    if (autorotateLabel) {
      autorotateLabel.textContent = autorotateEnabled ? 'Hentikan' : 'Auto-Putar';
    }
  }

  function switchSceneByIndex(idx) {
    if (idx < 0 || idx >= total) return;
    currentSceneIndex = idx;
    var target = scenes[idx];

    stopAutorotate();
    target.view.setParameters(target.data.initialViewParameters);
    target.scene.switchTo();
    startAutorotate();
    syncUI();

    try {
      localStorage.setItem(STORAGE_KEY, target.data.id);
    } catch (e) {}
  }

  function buildDrawerList(filter) {
    if (!sceneListElement) return;
    var q = (filter || '').trim().toLowerCase();
    var activeId = scenes[currentSceneIndex] ? scenes[currentSceneIndex].data.id : '';
    sceneListElement.innerHTML = '';

    scenes.forEach(function (sceneObj, idx) {
      var title = sceneObj.data.name || sceneObj.data.id;
      if (q && title.toLowerCase().indexOf(q) === -1 && String(idx + 1).indexOf(q) === -1) {
        return;
      }

      var btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'scene-btn' + (sceneObj.data.id === activeId ? ' active' : '');
      btn.dataset.id = sceneObj.data.id;

      var numSpan = document.createElement('span');
      numSpan.className = 'scene-num';
      numSpan.textContent = String(idx + 1);

      var textSpan = document.createElement('span');
      textSpan.textContent = title;

      btn.appendChild(numSpan);
      btn.appendChild(textSpan);

      btn.addEventListener('click', function () {
        switchSceneByIndex(idx);
        if (window.innerWidth < 768) {
          window.toggleDrawer();
        }
      });

      sceneListElement.appendChild(btn);
    });
  }

  function syncDrawerState(shouldFocusSearch) {
    if (drawerElement) {
      drawerElement.classList.toggle('open', drawerOpen);
    }
    document.body.classList.toggle('drawer-open', drawerOpen);
    var listBtn = document.getElementById('btn-list');
    if (listBtn) {
      listBtn.classList.toggle('active', drawerOpen);
    }
    if (drawerOpen) {
      buildDrawerList(drawerSearchElement ? drawerSearchElement.value : '');
      if (shouldFocusSearch && drawerSearchElement) {
        drawerSearchElement.focus();
      }
    }
  }

  window.toggleDrawer = function () {
    drawerOpen = !drawerOpen;
    syncDrawerState(true);
  };

  window.filterScenes = function (val) {
    buildDrawerList(val);
  };

  window.goRelative = function (offset) {
    var next = (currentSceneIndex + offset + total) % total;
    switchSceneByIndex(next);
  };

  window.toggleAutorotate = function () {
    autorotateEnabled = !autorotateEnabled;
    if (autorotateEnabled) {
      startAutorotate();
    } else {
      stopAutorotate();
    }
    updateAutorotateUI();
  };

  window.toggleFullscreen = function () {
    if (screenfull && screenfull.isEnabled) {
      screenfull.toggle();
      return;
    }
    if (!document.fullscreenElement) {
      if (document.documentElement.requestFullscreen) {
        document.documentElement.requestFullscreen();
      }
    } else if (document.exitFullscreen) {
      document.exitFullscreen();
    }
  };

  function syncFullscreenLabel() {
    var isFull = Boolean(document.fullscreenElement || (screenfull && screenfull.isFullscreen));
    if (fullscreenLabel) {
      fullscreenLabel.textContent = isFull ? 'Keluar' : 'Fullscreen';
    }
  }

  if (screenfull && screenfull.isEnabled) {
    screenfull.on('change', syncFullscreenLabel);
  } else {
    document.addEventListener('fullscreenchange', syncFullscreenLabel);
  }

  if (fullscreenBtn && !(document.documentElement.requestFullscreen || (screenfull && screenfull.isEnabled))) {
    fullscreenBtn.style.display = 'none';
  }

  document.addEventListener('keydown', function (e) {
    if (document.activeElement === drawerSearchElement) {
      if (e.key === 'Escape' && drawerOpen) window.toggleDrawer();
      return;
    }
    if (e.key === 'ArrowLeft') window.goRelative(-1);
    if (e.key === 'ArrowRight') window.goRelative(1);
    if (e.key === 'Escape' && drawerOpen) window.toggleDrawer();
  });

  function stopTouchAndScrollEventPropagation(element) {
    var eventList = ['touchstart', 'touchmove', 'touchend', 'touchcancel', 'wheel', 'mousewheel'];
    for (var i = 0; i < eventList.length; i++) {
      element.addEventListener(eventList[i], function (event) {
        event.stopPropagation();
      });
    }
  }

  function findSceneIndexById(id) {
    for (var i = 0; i < scenes.length; i++) {
      if (scenes[i].data.id === id) return i;
    }
    return -1;
  }

  function findSceneDataById(id) {
    for (var i = 0; i < data.scenes.length; i++) {
      if (data.scenes[i].id === id) return data.scenes[i];
    }
    return null;
  }

  function createLinkHotspotElement(hotspot) {
    var wrapper = document.createElement('div');
    wrapper.classList.add('hotspot', 'link-hotspot');

    var icon = document.createElement('img');
    icon.src = 'img/link.png';
    icon.classList.add('link-hotspot-icon');

    var transforms = ['-ms-transform', '-webkit-transform', 'transform'];
    for (var i = 0; i < transforms.length; i++) {
      icon.style[transforms[i]] = 'rotate(' + hotspot.rotation + 'rad)';
    }

    wrapper.addEventListener('click', function () {
      var targetIdx = findSceneIndexById(hotspot.target);
      if (targetIdx !== -1) {
        switchSceneByIndex(targetIdx);
      }
    });

    stopTouchAndScrollEventPropagation(wrapper);

    var targetData = findSceneDataById(hotspot.target);
    var tooltip = document.createElement('div');
    tooltip.classList.add('hotspot-tooltip', 'link-hotspot-tooltip');
    tooltip.textContent = targetData ? targetData.name : hotspot.target;

    wrapper.appendChild(icon);
    wrapper.appendChild(tooltip);

    return wrapper;
  }

  function createInfoHotspotElement(hotspot) {
    var wrapper = document.createElement('div');
    wrapper.classList.add('hotspot', 'info-hotspot');

    var header = document.createElement('div');
    header.classList.add('info-hotspot-header');

    var iconWrapper = document.createElement('div');
    iconWrapper.classList.add('info-hotspot-icon-wrapper');
    var icon = document.createElement('img');
    icon.src = 'img/info.png';
    icon.classList.add('info-hotspot-icon');
    iconWrapper.appendChild(icon);

    var titleWrapper = document.createElement('div');
    titleWrapper.classList.add('info-hotspot-title-wrapper');
    var title = document.createElement('div');
    title.classList.add('info-hotspot-title');
    title.innerHTML = hotspot.title;
    titleWrapper.appendChild(title);

    var closeWrapper = document.createElement('div');
    closeWrapper.classList.add('info-hotspot-close-wrapper');
    var closeIcon = document.createElement('img');
    closeIcon.src = 'img/close.png';
    closeIcon.classList.add('info-hotspot-close-icon');
    closeWrapper.appendChild(closeIcon);

    header.appendChild(iconWrapper);
    header.appendChild(titleWrapper);
    header.appendChild(closeWrapper);

    var text = document.createElement('div');
    text.classList.add('info-hotspot-text');
    text.innerHTML = hotspot.text;

    wrapper.appendChild(header);
    wrapper.appendChild(text);

    var modal = document.createElement('div');
    modal.innerHTML = wrapper.innerHTML;
    modal.classList.add('info-hotspot-modal');
    document.body.appendChild(modal);

    var toggle = function () {
      wrapper.classList.toggle('visible');
      modal.classList.toggle('visible');
    };

    wrapper.querySelector('.info-hotspot-header').addEventListener('click', toggle);
    modal.querySelector('.info-hotspot-close-wrapper').addEventListener('click', toggle);

    stopTouchAndScrollEventPropagation(wrapper);

    return wrapper;
  }

  // Initial render.
  syncDrawerState(false);
  updateAutorotateUI();
  switchSceneByIndex(currentSceneIndex);
})();

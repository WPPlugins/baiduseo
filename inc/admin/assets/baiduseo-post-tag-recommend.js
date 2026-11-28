;(function () {
  const config = window.baiduseoPostTagRecommend
  if (!config || !config.postId) return

  const state = {
    tags: [],
    rendered: false,
    debounceTimer: null,
    lastPayload: '',
    loading: true,
    watching: false,
    batchIndex: 0
  }

  mountWhenReady()
  document.addEventListener('DOMContentLoaded', mountWhenReady)
  window.addEventListener('load', mountWhenReady)
  setTimeout(mountWhenReady, 300)
  setTimeout(mountWhenReady, 1000)
  fetchTags().finally(watchEditorChanges)

  function fetchTags() {
    state.loading = true
    render()
    const editorContent = getEditorContent()
    if (!editorContent.ready) {
      clearTimeout(state.debounceTimer)
      return new Promise((resolve) => {
        state.debounceTimer = setTimeout(() => {
          fetchTags().finally(resolve)
        }, 300)
      })
    }
    const request = new URLSearchParams()
    request.append('action', 'baiduseo_recommend_post_tags')
    request.append('nonce', config.nonce)
    request.append('post_id', config.postId)
    request.append('title', editorContent.title)
    request.append('content', editorContent.content)
    const payload = request.toString()
    state.lastPayload = payload

    return fetch(config.ajaxUrl, {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded'
      },
      body: payload
    })
      .then((response) => response.json())
      .then((response) => {
        if (state.lastPayload !== payload) return
        setTags(response)
        const wrap = document.querySelector('.baiduseo_wztkj_tag_recommend')
        if (wrap) refresh(wrap)
      })
      .catch(() => {
        const wrap = document.querySelector('.baiduseo_wztkj_tag_recommend')
        if (wrap) refresh(wrap)
      })
      .finally(() => {
        state.loading = false
        const wrap = document.querySelector('.baiduseo_wztkj_tag_recommend')
        if (wrap) refresh(wrap)
      })
  }

  function setTags(response) {
    const currentTermIds = getCurrentTermIds()
    const currentTagCount = getCurrentTagCount()
    const limit = Number(config.tagLimit) || 0
    if (limit && currentTagCount >= limit) {
      state.tags = []
      state.batchIndex = 0
      return
    }
    state.tags = response && response.code && Array.isArray(response.data) ? response.data.filter((tag) => !currentTermIds.includes(tag.term_id)) : []
    if (limit) {
      state.tags = state.tags.slice(0, limit - currentTagCount)
    }
    state.batchIndex = 0
  }

  function mountWhenReady() {
    render()
    if (state.rendered) return
    const observer = new MutationObserver(() => {
      render()
      if (state.rendered) {
        observer.disconnect()
      }
    })
    observer.observe(document.body, { childList: true, subtree: true })
  }

  function render() {
    const target = getTagPanel()
    if (!target) return
    let wrap = target.querySelector('.baiduseo_wztkj_tag_recommend')
    if (!wrap) {
      wrap = document.createElement('div')
      wrap.className = 'baiduseo_wztkj_tag_recommend'
      wrap.style.marginTop = '10px'
      wrap.style.lineHeight = '1.8'
      target.appendChild(wrap)
    }
    state.rendered = true
    refresh(wrap)
  }

  function getTagPanel() {
    const classic = document.querySelector('#tagsdiv-' + config.taxonomy + ' .inside')
    if (classic) return classic
    const panels = document.querySelectorAll('.components-panel__body')
    for (const panel of panels) {
      const text = panel.textContent || ''
      if (text.includes(config.label) || text.includes('标签') || text.toLowerCase().includes('tag')) return panel
    }
    return null
  }

  function refresh(wrap) {
    wrap.innerHTML = ''
    const header = document.createElement('div')
    header.style.display = 'flex'
    header.style.alignItems = 'center'
    header.style.justifyContent = 'space-between'
    header.style.marginBottom = '6px'
    const label = document.createElement('strong')
    label.textContent = '推荐标签'
    header.appendChild(label)
    if (!state.loading && state.tags.length > 3) {
      const changeButton = document.createElement('button')
      changeButton.type = 'button'
      changeButton.className = 'button-link'
      changeButton.textContent = '换一批'
      changeButton.addEventListener('click', () => changeBatch(wrap))
      header.appendChild(changeButton)
    }
    wrap.appendChild(header)
    if (state.loading && !state.tags.length) {
      const tip = document.createElement('span')
      tip.style.color = '#666'
      tip.textContent = '正在分析标签...'
      wrap.appendChild(tip)
      return
    }
    if (!state.tags.length) {
      const tip = document.createElement('span')
      tip.style.color = '#999'
      tip.textContent = '暂无匹配推荐'
      wrap.appendChild(tip)
      return
    }
    const list = document.createElement('div')
    list.style.display = 'flex'
    list.style.flexDirection = "column"
    list.style.gap = '6px'
    const pageSize = 3
    const start = (state.batchIndex * pageSize) % state.tags.length
    const tags = state.tags.slice(start, start + pageSize)
    if (tags.length < pageSize) {
      tags.push(...state.tags.slice(0, pageSize - tags.length))
    }
    tags.forEach((tag) => {
      const item = document.createElement('span')
      item.style.display = 'flex'
      item.style.alignItems = 'center'
      item.style.gap = '10px'
      const nameWrap = document.createElement('span')
      nameWrap.style.maxWidth = "50%"
      nameWrap.style.overflow = 'hidden'
      nameWrap.style.textOverflow = 'ellipsis'
      nameWrap.style.whiteSpace = 'nowrap'
      const name = document.createElement('span')
      name.textContent = tag.name
      name.title = tag.name
      if (Array.isArray(tag.reasons) && tag.reasons.length) {
        item.title = tag.reasons.join('，')
      }
      const actions = document.createElement('span')
      actions.appendChild(createAction('添加', () => addTag(tag, item, wrap)))
      actions.appendChild(createAction('忽略', () => ignoreTag(tag.term_id, wrap), true))
      nameWrap.appendChild(name)
      item.appendChild(nameWrap)
      item.appendChild(actions)
      list.appendChild(item)
    })
    wrap.appendChild(list)
  }

  function createAction(text, handler, muted) {
    const button = document.createElement('button')
    button.type = 'button'
    button.className = 'button-link'
    button.style.marginLeft = '4px'
    if (muted) button.style.color = '#999'
    button.textContent = text
    button.addEventListener('click', handler)
    return button
  }

  function changeBatch(wrap) {
    state.batchIndex += 1
    refresh(wrap)
  }

  function addTag(tag, item, wrap) {
    if (window.wp && window.wp.data && window.wp.data.dispatch && window.wp.data.select) {
      const editor = window.wp.data.dispatch('core/editor')
      const current = window.wp.data.select('core/editor').getEditedPostAttribute(config.restBase) || []
      const limit = Number(config.tagLimit) || 0
      if (limit && getCurrentTagCount() >= limit) {
        removeTag(tag.term_id, wrap)
        return
      }
      if (editor && editor.editPost && !current.includes(tag.term_id)) {
        editor.editPost({ [config.restBase]: current.concat(tag.term_id) })
      }
      removeTag(tag.term_id, wrap)
      return
    }
    const input = document.querySelector('#new-tag-' + config.taxonomy)
    const addButton = document.querySelector('#' + config.taxonomy + ' .tagadd, #tagsdiv-' + config.taxonomy + ' .tagadd')
    if (input && addButton) {
      input.value = tag.name
      addButton.click()
      removeTag(tag.term_id, wrap)
      return
    }
    item.remove()
  }

  function ignoreTag(termId, wrap) {
    const request = new URLSearchParams()
    request.append('action', 'baiduseo_ignore_post_tag')
    request.append('nonce', config.nonce)
    request.append('post_id', config.postId)
    request.append('term_id', termId)
    fetch(config.ajaxUrl, {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded'
      },
      body: request.toString()
    })
      .then((response) => response.json())
      .then((response) => {
        setTags(response)
        refresh(wrap)
      })
  }

  function removeTag(termId, wrap) {
    state.tags = state.tags.filter((tag) => tag.term_id !== termId)
    refresh(wrap)
  }

  function getCurrentTermIds() {
    if (window.wp && window.wp.data && window.wp.data.select) {
      const editor = window.wp.data.select('core/editor')
      if (editor && editor.getEditedPostAttribute) {
        return (editor.getEditedPostAttribute(config.restBase) || []).map((termId) => Number(termId))
      }
    }
    return []
  }

  function getCurrentTagCount() {
    const blockEditorIds = getCurrentTermIds()
    if (blockEditorIds.length) return blockEditorIds.length
    const classicTags = document.querySelectorAll('#tagsdiv-' + config.taxonomy + ' .tagchecklist span')
    return classicTags.length
  }

  function getEditorContent() {
    if (window.wp && window.wp.data && window.wp.data.select) {
      const editor = window.wp.data.select('core/editor')
      if (editor && editor.getEditedPostAttribute) {
        const title = editor.getEditedPostAttribute('title')
        const content = editor.getEditedPostAttribute('content')
        return {
          title: title || '',
          content: content || '',
          ready: title !== undefined && content !== undefined
        }
      }
      return {
        title: '',
        content: '',
        ready: false
      }
    }
    const title = document.querySelector('#title')
    const content = document.querySelector('#content')
    return {
      title: title ? title.value : '',
      content: content ? content.value : '',
      ready: Boolean(title || content)
    }
  }

  function watchEditorChanges() {
    if (state.watching) return
    state.watching = true
    if (window.wp && window.wp.data && window.wp.data.subscribe) {
      let previous = JSON.stringify(getEditorContent())
      window.wp.data.subscribe(() => {
        const current = JSON.stringify(getEditorContent())
        if (current !== previous) {
          previous = current
          queueFetch()
          mountWhenReady()
        }
      })
      return
    }
    const title = document.querySelector('#title')
    const content = document.querySelector('#content')
    ;[title, content].forEach((element) => {
      if (element) {
        element.addEventListener('input', queueFetch)
        element.addEventListener('focus', mountWhenReady)
      }
    })
  }

  function queueFetch() {
    state.loading = true
    render()
    clearTimeout(state.debounceTimer)
    state.debounceTimer = setTimeout(fetchTags, 1500)
  }
})()

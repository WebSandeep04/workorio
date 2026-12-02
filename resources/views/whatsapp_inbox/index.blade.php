@extends('layouts.app')
@section('title', 'WhatsApp Inbox')
@section('page_title', 'WhatsApp Inbox')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/lms-hub.css') }}?v={{ file_exists(public_path('css/lms-hub.css')) ? filemtime(public_path('css/lms-hub.css')) : '1' }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  .inbox-workspace,
  .lms-top-bar,
  .modal {
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
  }

  .inbox-workspace {
    padding: 0 1.25rem 1.25rem;
    color: #0F172A;
  }

  .inbox-shell {
    height: calc(100vh - 175px);
    min-height: 520px;
    background: #FFFFFF;
    border-radius: 14px;
    border: 1px solid #E2E8F0;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
    overflow: hidden;
    display: flex;
    flex-direction: row;
  }

  .inbox-sidebar {
    width: 340px;
    flex-shrink: 0;
    border-right: 1px solid #E2E8F0;
    display: flex;
    flex-direction: column;
    height: 100%;
    background: #FFFFFF;
  }

  .inbox-chat-pane {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    height: 100%;
    position: relative;
    background: #F8FAFD;
  }

  .inbox-filter-pills {
    display: flex;
    gap: 5px;
    flex-wrap: nowrap;
    overflow-x: auto;
  }
  .inbox-filter-pills::-webkit-scrollbar { display: none; }

  .inbox-pill-btn {
    border: 1px solid #E2E8F0;
    background: #FFFFFF;
    color: #475569;
    font-size: 11px;
    font-weight: 700;
    padding: 4px 9px;
    border-radius: 999px;
    white-space: nowrap;
    cursor: pointer;
    transition: all 0.15s ease;
  }
  .inbox-pill-btn:hover { border-color: #CBD5E1; background: #F8FAFC; }
  .inbox-pill-btn.active {
    background: #1D74F9;
    border-color: #1D74F9;
    color: #FFFFFF;
  }

  .contact-item {
    padding: 12px 14px;
    border-bottom: 1px solid #F1F5F9;
    cursor: pointer;
    transition: background 0.15s ease;
    border-left: 3px solid transparent;
  }
  .contact-item:hover {
    background: #F8FAFC;
  }
  .contact-item.active-chat {
    background: #EFF6FF !important;
    border-left: 3px solid #1D74F9 !important;
  }

  .contact-avatar {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: linear-gradient(135deg, #EFF6FF 0%, #F3E8FF 100%);
    color: #1D74F9;
    font-size: 12px;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #DBEAFE;
    flex-shrink: 0;
  }

  .bubble-in {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px 12px 12px 2px;
    padding: 10px 14px;
    max-width: 78%;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
  }
  .bubble-out {
    background: #EFF6FF;
    border: 1px solid #DBEAFE;
    border-radius: 12px 12px 2px 12px;
    padding: 10px 14px;
    max-width: 78%;
    box-shadow: 0 1px 2px rgba(29, 116, 249, 0.06);
  }

  .btn-back-mobile {
    display: none;
    background: transparent;
    border: none;
    color: #1D74F9;
    margin-right: 8px;
    padding: 4px;
  }

  @media (max-width: 767.98px) {
    .inbox-sidebar { width: 100%; }
    .inbox-chat-pane { display: none; width: 100%; }
    #chatPanel.active-mobile { display: flex !important; }
    #contactListPanel.hide-mobile { display: none !important; }
    .btn-back-mobile { display: inline-flex !important; align-items: center; }
  }
</style>
@endpush

@section('content')
<div class="container-fluid inbox-workspace">
  <div id="alertBox"></div>

  <!-- Workspace Breadcrumb & Header Bar -->
  <div class="lms-top-bar mb-2">
    <div class="lms-title-group">
      <div class="d-flex align-items-center gap-2 mb-1">
        <span class="badge" style="background: rgba(29, 116, 249, 0.08); color: #1D74F9; font-weight: 700; font-size: 11px; padding: 4px 8px; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.5px;">SalesHub / WhatsApp Management</span>
        <span style="color: #94A3B8; font-size: 12px;">/</span>
        <span style="color: #0F172A; font-size: 12px; font-weight: 700;">Inbox</span>
      </div>
      <h2 style="font-size: 21px; font-weight: 800; margin: 0; color: #0F172A; display: flex; align-items: center; gap: 8px;">
        <span class="lms-grad-word">WhatsApp</span>
        <span>Inbox</span>
      </h2>
    </div>

    <div class="d-flex align-items-center flex-wrap gap-2">
      <div class="lms-ws-tabs">
        <a href="{{ route('whatsapp-campaigns.index') }}" class="lms-ws-tab" style="text-decoration: none;">
          <i class="bi bi-whatsapp"></i>
          <span>Campaigns</span>
        </a>
        <a href="{{ route('whatsapp-inbox.index') }}" class="lms-ws-tab active" style="text-decoration: none;">
          <i class="bi bi-chat-left-dots"></i>
          <span>Inbox</span>
        </a>
        <a href="{{ route('whatsapp-templates.index') }}" class="lms-ws-tab" style="text-decoration: none;">
          <i class="bi bi-layout-text-window"></i>
          <span>Templates</span>
        </a>
      </div>

      <button type="button" onclick="loadMessages()" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1" style="height: 36px; border-radius: 9px; font-weight: 600; font-size: 12px; padding: 0 12px;">
        <i class="bi bi-arrow-clockwise"></i> Refresh
      </button>
    </div>
  </div>

  <!-- Split-Pane Chat Shell -->
  <div class="inbox-shell">

    <!-- Left Panel: Conversations List -->
    <div class="inbox-sidebar" id="contactListPanel">
      <div class="p-3 border-bottom" style="background: #F8FAFC;">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <span class="fw-bold text-dark" style="font-size: 13.5px;">Conversations</span>
          <span class="badge rounded-pill" style="background: #EFF6FF; color: #1D74F9; border: 1px solid #DBEAFE; font-weight: 700; font-size: 11px;" id="total_numbers_count">0</span>
        </div>
        <div class="position-relative mb-2">
          <i class="bi bi-search" style="position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 12.5px;"></i>
          <input type="text" id="search_inbox" class="form-control form-control-sm" placeholder="Search contacts or messages..." onkeyup="filterContacts()" style="padding-left: 32px; border-radius: 8px; border-color: #E2E8F0; height: 34px; font-size: 12.5px;">
        </div>
        <div class="inbox-filter-pills">
          <button type="button" class="inbox-pill-btn active" id="filter_all" onclick="setFilter('all')">All (<span id="count_all">0</span>)</button>
          <button type="button" class="inbox-pill-btn" id="filter_unread" onclick="setFilter('unread')">Unread (<span id="count_unread">0</span>)</button>
          <button type="button" class="inbox-pill-btn" id="filter_read" onclick="setFilter('read')">Read (<span id="count_read">0</span>)</button>
          <button type="button" class="inbox-pill-btn" id="filter_converted" onclick="setFilter('converted')">Converted (<span id="count_converted">0</span>)</button>
        </div>
      </div>

      <div class="flex-grow-1 overflow-auto" id="contacts_list">
        <div class="text-center py-5 text-muted small">
          <div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading conversations...
        </div>
      </div>
    </div>

    <!-- Right Panel: Active Chat -->
    <div class="inbox-chat-pane" id="chatPanel">

      <!-- Default Empty State -->
      <div id="chat_empty_state" class="d-flex flex-column justify-content-center align-items-center h-100 w-100" style="position: absolute; top: 0; left: 0; z-index: 10; background: #F8FAFD;">
        <div class="rounded-circle d-flex justify-content-center align-items-center mb-3" style="width: 72px; height: 72px; background: #EFF6FF; border: 1px solid #DBEAFE;">
          <i class="bi bi-whatsapp" style="font-size: 2rem; color: #1D74F9;"></i>
        </div>
        <h6 class="text-dark fw-bold mb-1">Select a conversation</h6>
        <p class="text-muted small mb-0">Choose a contact from the left sidebar to view chat history and reply.</p>
      </div>

      <!-- Chat Header -->
      <div class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center" style="background: #FFFFFF; min-height: 60px;">
        <div class="d-flex align-items-center min-width-0">
          <button type="button" class="btn-back-mobile" onclick="closeChatMobile()">
            <i class="bi bi-arrow-left fs-5"></i>
          </button>
          <span class="contact-avatar me-2"><i class="bi bi-person-fill"></i></span>
          <div style="line-height: 1.25; min-width: 0;" class="me-2">
            <div class="mb-0 fw-bold text-truncate text-dark" id="chat_header_name" style="font-size: 13.5px;">-</div>
            <div class="text-muted text-truncate" id="modalSenderNumber" style="font-size: 11.5px;">-</div>
          </div>
        </div>
        <div class="d-flex align-items-center gap-2 flex-shrink-0">
          <button type="button" class="btn btn-sm btn-light border fw-semibold align-items-center gap-1" id="btnMarkAsRead" onclick="markChatAsRead()" title="Mark as Read" style="display: none; border-radius: 8px; font-size: 12px; color: #059669;">
            <i class="bi bi-check2-all"></i> <span class="d-none d-md-inline">Mark as Read</span>
          </button>
          <button type="button" class="btn btn-sm text-white fw-bold align-items-center gap-1" onclick="openLeadModalWithData()" id="btnConvertToLead" title="Convert to Lead" style="display: none; background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; border-radius: 8px; font-size: 12px;">
            <i class="bi bi-person-plus-fill"></i> <span class="d-none d-md-inline">Convert to Lead</span>
          </button>
        </div>
      </div>

      <!-- Chat History Body -->
      <div class="flex-grow-1 overflow-auto p-3 p-md-4" id="chatHistoryBody" style="background: #F8FAFD;"></div>

      <!-- 24h Window Alert -->
      <div id="replyExpiredAlert" class="alert alert-warning border-0 m-2 small" style="display: none; border-radius: 8px;">
        <i class="bi bi-info-circle me-1"></i> The 24-hour customer service window for free-form replies has expired. Use a template campaign instead.
      </div>

      <!-- Chat Composer Footer -->
      <div class="p-3 border-top flex-column align-items-start" id="replyFooter" style="display: none; background: #FFFFFF;">
        <div id="filePreviewContainer" style="display: none; width: 100%; margin-bottom: 8px;">
          <div class="d-flex align-items-center bg-light p-2 border rounded-3" style="max-width: 320px;">
            <i class="bi bi-file-earmark-text text-primary fs-5 me-2" id="filePreviewIcon"></i>
            <div class="text-truncate flex-grow-1 fw-semibold" id="filePreviewName" style="font-size: 12.5px;">filename.pdf</div>
            <button type="button" class="btn-close ms-2" style="font-size: 10px;" onclick="clearReplyFile()"></button>
          </div>
        </div>
        <div class="d-flex align-items-center gap-2 w-100">
          <button type="button" class="btn btn-light border" onclick="document.getElementById('replyFile').click()" title="Attach File" style="height: 40px; width: 40px; border-radius: 9px; display: inline-flex; align-items: center; justify-content: center;">
            <i class="bi bi-paperclip text-secondary"></i>
          </button>
          <input type="file" id="replyFile" style="display: none;" onchange="handleReplyFileSelect(this)">
          <input type="text" id="replyMessage" class="form-control" placeholder="Type a reply message..." style="height: 40px; border-radius: 9px; border-color: #E2E8F0; font-size: 13px;" onkeypress="if(event.key === 'Enter') sendReply();">
          <button type="button" class="btn text-white fw-bold px-3" id="sendReplyBtn" onclick="sendReply()" style="height: 40px; border-radius: 9px; background: linear-gradient(135deg, #1D74F9 0%, #A811F7 100%); border: none; display: inline-flex; align-items: center; gap: 6px; white-space: nowrap;">
            <i class="bi bi-send-fill"></i> <span class="d-none d-sm-inline">Send</span>
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

@include('partials.add-lead-modal')
@endsection

@push('scripts')
<script>
let allMessages = [];
let uniqueMessages = [];
let currentFilter = 'all';

function escapeHtml(text) {
    if (text === null || text === undefined) return '';
    return String(text)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function getInitials(name) {
    if (!name) return 'W';
    const clean = String(name).trim();
    if (/^\+?\d+$/.test(clean)) return '#';
    const parts = clean.split(/\s+/);
    return (parts[0][0] + (parts[1] ? parts[1][0] : '')).toUpperCase();
}

function showAlert(type, message) {
    const alertType = type === 'error' ? 'danger' : type;
    const icon = alertType === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';
    $('#alertBox').html(`
        <div class="alert alert-${alertType} alert-dismissible fade show border-0 shadow-sm mb-2" role="alert" style="border-radius: 10px; font-size: 13px;">
            <i class="bi ${icon} me-2"></i>${escapeHtml(message)}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `);
    setTimeout(() => { $('#alertBox .alert').alert('close'); }, 4500);
}

$(document).ready(function() {
    loadMessages();
});

function openLeadModalWithData() {
    const name = $('#chat_header_name').text();
    const number = $('#modalSenderNumber').text();

    if (name && name !== '-' && name !== number) {
        $('#add_lead_contactPerson').val(name);
    } else {
        $('#add_lead_contactPerson').val('');
    }
    $('#add_lead_contactNumber').val(number);
    $('#addLeadModal').modal('show');
}

function loadMessages() {
    $('#contacts_list').html('<div class="text-center py-5 text-muted small"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading conversations...</div>');

    $.ajax({
        url: `{{ route('whatsapp-inbox.fetch') }}`,
        type: 'GET',
        success: function(response) {
            allMessages = response.data || [];

            if (allMessages.length === 0) {
                uniqueMessages = [];
                renderContactList();
                return;
            }

            const groupedMessages = {};
            allMessages.forEach(msg => {
                const isReply = ['reply', 'image_reply', 'document_reply'].includes(msg.message_type);
                const contactNumber = isReply ? msg.receiver_number : msg.sender_number;
                if (!contactNumber) return;

                if (!groupedMessages[contactNumber]) {
                    groupedMessages[contactNumber] = { ...msg };
                    groupedMessages[contactNumber].contact_number = contactNumber;
                    groupedMessages[contactNumber].unread_count = (!isReply && msg.is_read == 0) ? 1 : 0;
                } else {
                    if (!isReply && msg.is_read == 0) {
                        groupedMessages[contactNumber].unread_count++;
                    }
                    const currentName = groupedMessages[contactNumber].sender_name;
                    const newName = msg.sender_name;
                    const bestName = newName && !isReply ? newName : (currentName || newName);
                    const isLead = groupedMessages[contactNumber].is_lead || msg.is_lead;

                    const existingDate = new Date(groupedMessages[contactNumber].received_at);
                    const newDate = new Date(msg.received_at);

                    if (newDate > existingDate) {
                        const oldUnread = groupedMessages[contactNumber].unread_count;
                        groupedMessages[contactNumber] = { ...msg };
                        groupedMessages[contactNumber].contact_number = contactNumber;
                        groupedMessages[contactNumber].unread_count = oldUnread;
                        groupedMessages[contactNumber].sender_name = bestName;
                        groupedMessages[contactNumber].is_lead = isLead;
                    } else {
                        groupedMessages[contactNumber].sender_name = bestName;
                        groupedMessages[contactNumber].is_lead = isLead;
                    }
                }
            });

            Object.values(groupedMessages).forEach(msg => {
                msg.sender_number = msg.contact_number;
            });

            uniqueMessages = Object.values(groupedMessages);
            uniqueMessages.sort((a, b) => new Date(b.received_at) - new Date(a.received_at));

            renderContactList();
        },
        error: function() {
            $('#contacts_list').html('<div class="text-center py-5 text-danger small">Error loading messages.</div>');
        }
    });
}

function renderContactList() {
    let unreadCount = 0;
    let readCount = 0;
    let convertedCount = 0;

    let html = '';
    if (uniqueMessages.length === 0) {
        html = '<div class="text-center py-5 text-muted small"><i class="bi bi-inbox fs-3 d-block mb-2"></i>No conversations found.</div>';
    } else {
        uniqueMessages.forEach(msg => {
            if (msg.is_lead) {
                convertedCount++;
            } else if (msg.unread_count > 0) {
                unreadCount++;
            } else {
                readCount++;
            }

            const senderName = msg.sender_name || msg.sender_number;
            const rawText = (msg.message_text && msg.message_text.trim() !== 'null') ? msg.message_text.trim() : '';
            let text = rawText ? rawText : (msg.media_url ? 'Media attachment' : (msg.message_type === 'button' ? 'Button clicked' : (msg.message_type === 'reaction' ? 'Reacted with emoji' : (msg.message_type && msg.message_type !== 'text' ? msg.message_type : 'No text'))));
            if (text.length > 35) text = text.substring(0, 35) + '...';

            const time = new Date(msg.received_at);
            let timeStr = time.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            if (time.toDateString() !== new Date().toDateString()) {
                timeStr = time.toLocaleDateString([], { month: 'short', day: 'numeric' });
            }

            const isMedia = msg.media_url || ['image', 'document', 'image_reply', 'document_reply'].includes(msg.message_type);
            const mediaIcon = isMedia ? '<i class="bi bi-paperclip me-1"></i>' : '';
            const isReply = ['reply', 'image_reply', 'document_reply'].includes(msg.message_type);
            const senderIndicator = isReply ? '<i class="bi bi-check2-all text-primary me-1"></i>' : '';

            const unreadBadge = msg.unread_count > 0 ? `<span class="badge bg-success rounded-pill ms-1" style="font-size: 10px;">${msg.unread_count}</span>` : '';
            const fwClass = msg.unread_count > 0 ? 'fw-bold text-dark' : '';
            const convertedBadge = msg.is_lead ? '<span class="badge ms-1" style="background: #EFF6FF; color: #1D74F9; border: 1px solid #DBEAFE; font-size: 10px;">Lead</span>' : '';

            html += `
                <div class="contact-item" data-unread="${msg.unread_count > 0 ? 'true' : 'false'}" data-converted="${msg.is_lead ? 'true' : 'false'}" data-number="${escapeHtml(msg.sender_number)}" data-sender-name="${escapeHtml(msg.sender_name || '')}" onclick="selectContact(this)">
                    <div class="d-flex align-items-center gap-2">
                        <span class="contact-avatar">${getInitials(senderName)}</span>
                        <div class="flex-grow-1 min-width-0">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <div class="text-truncate ${msg.unread_count > 0 ? 'fw-bold' : 'fw-semibold'} text-dark" style="font-size: 13px; max-width: 72%;">${escapeHtml(senderName)}</div>
                                <small class="text-muted flex-shrink-0" style="font-size: 11px;">${escapeHtml(timeStr)}</small>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="text-muted text-truncate ${fwClass}" style="font-size: 12px; max-width: 74%;">
                                    ${senderIndicator}${mediaIcon}${escapeHtml(text)}
                                </div>
                                <div class="flex-shrink-0">
                                    ${unreadBadge}${convertedBadge}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });
    }

    $('#contacts_list').html(html);
    $('#count_all').text(uniqueMessages.length);
    $('#total_numbers_count').text(uniqueMessages.length);
    $('#count_unread').text(unreadCount);
    $('#count_read').text(readCount);
    $('#count_converted').text(convertedCount);

    filterContacts();
}

function selectContact(el) {
    const number = $(el).attr('data-number');
    const name = $(el).attr('data-sender-name') || '';
    viewChatHistory(number, name);
}

function setFilter(filterType) {
    currentFilter = filterType;
    $('.inbox-pill-btn').removeClass('active');
    $(`#filter_${filterType}`).addClass('active');
    filterContacts();
}

function filterContacts() {
    const query = ($('#search_inbox').val() || '').toLowerCase();
    $('.contact-item').each(function() {
        const text = $(this).text().toLowerCase();
        const isUnread = $(this).data('unread') === true;
        const isConverted = $(this).data('converted') === true;

        const matchQuery = text.indexOf(query) > -1;
        let matchFilter = true;

        if (currentFilter === 'unread') matchFilter = isUnread;
        else if (currentFilter === 'read') matchFilter = !isUnread && !isConverted;
        else if (currentFilter === 'converted') matchFilter = isConverted;

        $(this).toggle(matchQuery && matchFilter);
    });
}

function showChatMobile() {
    $('#contactListPanel').addClass('hide-mobile');
    $('#chatPanel').addClass('active-mobile');
}

function closeChatMobile() {
    $('#chatPanel').removeClass('active-mobile');
    $('#contactListPanel').removeClass('hide-mobile');
    $('.contact-item').removeClass('active-chat');
    $('#chat_empty_state').removeClass('d-none').addClass('d-flex');
}

function viewChatHistory(senderNumber, senderName = '') {
    showChatMobile();
    $('#chat_empty_state').removeClass('d-flex').addClass('d-none');

    $('#modalSenderNumber').text(senderNumber);
    $('#chat_header_name').text(senderName || senderNumber);

    const msgObj = uniqueMessages.find(m => m.sender_number === senderNumber);
    if (msgObj && msgObj.is_lead) {
        $('#btnConvertToLead').css('display', 'none');
    } else {
        $('#btnConvertToLead').css('display', 'inline-flex');
    }

    $('.contact-item').removeClass('active-chat');
    const activeEl = $(`.contact-item[data-number="${senderNumber}"]`);
    activeEl.addClass('active-chat');

    if (activeEl.data('unread') === true) {
        $('#btnMarkAsRead').css('display', 'inline-flex');
    } else {
        $('#btnMarkAsRead').css('display', 'none');
    }

    $('#replyMessage').val('');
    clearReplyFile();

    const history = allMessages.filter(msg =>
        msg.sender_number === senderNumber ||
        (['reply', 'image_reply', 'document_reply'].includes(msg.message_type) && msg.receiver_number === senderNumber)
    );
    history.sort((a, b) => new Date(a.received_at) - new Date(b.received_at));

    let chatHtml = '';
    let lastReceivedDate = null;

    history.forEach(msg => {
        const time = new Date(msg.received_at).toLocaleString();
        const isReply = ['reply', 'image_reply', 'document_reply'].includes(msg.message_type);

        if (!isReply) {
            if (!lastReceivedDate || new Date(msg.received_at) > lastReceivedDate) {
                lastReceivedDate = new Date(msg.received_at);
            }
        }

        let mediaDisplay = '';
        if (msg.media_url) {
            const safeUrl = escapeHtml(msg.media_url);
            const isImg = (msg.message_type === 'image' || msg.message_type === 'image_reply');
            if (isImg) {
                mediaDisplay = `<div class="mb-2"><a href="${safeUrl}" target="_blank"><img src="${safeUrl}" class="img-fluid rounded shadow-sm" style="max-height: 160px;"></a></div>`;
            } else {
                mediaDisplay = `<div class="mb-2"><a href="${safeUrl}" target="_blank" class="btn btn-sm btn-light border" style="font-size: 12px; border-radius: 7px;"><i class="bi bi-file-earmark-arrow-down me-1"></i> View Attachment</a></div>`;
            }
        }

        const rawText = (msg.message_text && msg.message_text.trim() !== 'null') ? msg.message_text.trim() : '';
        let textDisplay = rawText ? `<div class="mb-1 text-dark" style="font-size: 13px; line-height: 1.45;">${escapeHtml(rawText)}</div>` : '';
        if (!rawText && !msg.media_url) {
            if (msg.message_type === 'button') textDisplay = '<span class="text-muted fst-italic small">Button Clicked</span>';
            else if (msg.message_type === 'reaction') textDisplay = '<span class="text-muted fst-italic small">Reacted with emoji</span>';
            else textDisplay = '<span class="text-muted fst-italic small">(No text)</span>';
        }

        if (isReply) {
            chatHtml += `
                <div class="mb-3 d-flex justify-content-end">
                    <div class="bubble-out">
                        ${mediaDisplay}
                        ${textDisplay}
                        <div class="text-muted text-end" style="font-size: 10.5px;">${escapeHtml(time)}</div>
                    </div>
                </div>
            `;
        } else {
            const badge = (msg.message_type !== 'text' && !msg.media_url) ? `<span class="badge bg-light text-secondary border me-1" style="font-size: 10px;">${escapeHtml(msg.message_type)}</span>` : '';
            chatHtml += `
                <div class="mb-3 d-flex justify-content-start">
                    <div class="bubble-in">
                        ${mediaDisplay}
                        ${textDisplay}
                        <div class="text-muted text-end" style="font-size: 10.5px;">${badge}${escapeHtml(time)}</div>
                    </div>
                </div>
            `;
        }
    });

    $('#chatHistoryBody').html(chatHtml);

    if (lastReceivedDate) {
        const diffHours = (new Date() - lastReceivedDate) / (1000 * 60 * 60);
        if (diffHours < 23.5) {
            $('#replyFooter').css('display', 'flex');
            $('#replyExpiredAlert').hide();
        } else {
            $('#replyFooter').hide();
            $('#replyExpiredAlert').show();
        }
    } else {
        $('#replyFooter').hide();
        $('#replyExpiredAlert').hide();
    }

    setTimeout(() => {
        const bodyEl = $('#chatHistoryBody')[0];
        if (bodyEl) bodyEl.scrollTop = bodyEl.scrollHeight;
    }, 80);
}

function markChatAsRead() {
    const senderNumber = $('#modalSenderNumber').text();
    if (!senderNumber || senderNumber === '-') return;

    const activeEl = $(`.contact-item[data-number="${senderNumber}"]`);
    if (activeEl.length === 0 || activeEl.data('unread') === false) return;

    const $btn = $('#btnMarkAsRead');
    $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');

    $.ajax({
        url: `{{ route('whatsapp-inbox.read') }}`,
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            sender_number: senderNumber
        },
        success: function(res) {
            if (res.success) {
                const msgObj = uniqueMessages.find(m => m.sender_number === senderNumber);
                if (msgObj) msgObj.unread_count = 0;

                activeEl.data('unread', false);
                activeEl.find('.bg-success').remove();
                activeEl.find('.fw-bold').removeClass('fw-bold');

                const unreadCount = Math.max(0, parseInt($('#count_unread').text(), 10) - 1);
                const readCount = parseInt($('#count_read').text(), 10) + 1;
                $('#count_unread').text(unreadCount);
                $('#count_read').text(readCount);

                $btn.css('display', 'none');
                filterContacts();
            }
        },
        complete: function() {
            $btn.prop('disabled', false).html('<i class="bi bi-check2-all"></i> <span class="d-none d-md-inline">Mark as Read</span>');
        }
    });
}

function clearReplyFile() {
    $('#replyFile').val('');
    $('#filePreviewContainer').hide();
}

function handleReplyFileSelect(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        $('#filePreviewName').text(file.name);
        const ext = file.name.split('.').pop().toLowerCase();
        const isImage = ['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext);
        $('#filePreviewIcon').attr('class', isImage ? 'bi bi-image text-success fs-5 me-2' : 'bi bi-file-earmark-text text-primary fs-5 me-2');
        $('#filePreviewContainer').show();
    }
}

function sendReply() {
    const recipient = $('#modalSenderNumber').text();
    const message = $('#replyMessage').val().trim();
    const fileInput = document.getElementById('replyFile');
    const file = fileInput.files.length > 0 ? fileInput.files[0] : null;

    if (!message && !file) {
        showAlert('error', 'Please enter a message or attach a file.');
        return;
    }

    const $btn = $('#sendReplyBtn');
    const orig = $btn.html();
    $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');

    const formData = new FormData();
    formData.append('_token', '{{ csrf_token() }}');
    formData.append('recipient_number', recipient);
    if (message) formData.append('message', message);
    if (file) formData.append('file', file);

    $.ajax({
        url: `{{ route('whatsapp-inbox.reply') }}`,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            if (response.success) {
                $('#replyMessage').val('');
                clearReplyFile();

                const time = new Date().toLocaleString();
                let mediaHtml = '';
                if (file) {
                    const isImage = file.type.startsWith('image/');
                    mediaHtml = isImage
                        ? `<div class="mb-1"><i class="bi bi-image text-primary"></i> <small class="text-muted">Image sent</small></div>`
                        : `<div class="mb-1"><i class="bi bi-file-earmark-text text-primary"></i> <small class="text-muted">Document sent</small></div>`;
                }

                const chatHtml = `
                    <div class="mb-3 d-flex justify-content-end">
                        <div class="bubble-out">
                            ${mediaHtml}
                            ${message ? `<div class="mb-1 text-dark" style="font-size: 13px; line-height: 1.45;">${escapeHtml(message)}</div>` : ''}
                            <div class="text-muted text-end" style="font-size: 10.5px;">${escapeHtml(time)}</div>
                        </div>
                    </div>
                `;
                $('#chatHistoryBody').append(chatHtml);
                const bodyEl = $('#chatHistoryBody')[0];
                if (bodyEl) bodyEl.scrollTop = bodyEl.scrollHeight;
                loadMessages();
            } else {
                showAlert('error', response.message || 'Failed to send reply.');
            }
        },
        error: function(xhr) {
            showAlert('error', xhr.responseJSON?.message || 'Error sending reply');
        },
        complete: function() {
            $btn.prop('disabled', false).html(orig);
        }
    });
}
</script>
@endpush

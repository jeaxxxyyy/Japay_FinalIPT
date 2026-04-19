@extends('layouts.admin')

@section('title', 'Email Campaign')

@section('content')
<div class="card">
  <div class="card-header">
    <div class="card-title">Send Email Campaign</div>
  </div>
  <div class="card-body">
    <form method="POST" action="{{ route('email.send') }}" onsubmit="return validateEmailForm()">
      @csrf
      
      <div class="form-group">
        <label class="form-label">Recipients *</label>
        <div class="tag-wrap" id="tagWrap" onclick="document.getElementById('emailInput').focus()">
          <input type="text" id="emailInput" class="tag-input" placeholder="Add recipient email..." onkeydown="handleEmailInput(event)">
        </div>
        <input type="hidden" id="recipientsList" name="recipients" value="">
        <small style="color:#7a6f6a;display:block;margin-top:6px;">Enter email addresses and press Enter</small>
      </div>

      <div class="form-group">
        <label class="form-label">Subject *</label>
        <input type="text" id="subject" name="subject" class="form-input" placeholder="Email subject..." required>
      </div>

      <div class="form-group">
        <label class="form-label">Template *</label>
        <select id="template" name="template" class="form-select" onchange="applyTemplate(this.value)" required>
          <option value="">Choose a template...</option>
          <option value="welcome">Welcome Email</option>
          <option value="order">Order Confirmation</option>
          <option value="promotion">Promotional Offer</option>
          <option value="custom">Custom Message</option>
        </select>
      </div>

      <div class="form-group">
        <label class="form-label">Message *</label>
        <textarea id="message" name="message" class="form-textarea" placeholder="Write your message here..." required></textarea>
      </div>

      <div class="form-group">
        <label class="form-label">Attachments</label>
        <input type="file" id="attachment" name="attachment" class="form-input" onchange="handleAttach(this)">
        <small style="color:#7a6f6a;">Max 5MB file size</small>
      </div>

      <div style="display:flex;gap:10px;margin-top:20px;">
        <button type="submit" class="btn btn-primary">✉ Send Email</button>
        <button type="button" class="btn btn-outline" onclick="saveDraft()">💾 Save Draft</button>
      </div>
    </form>
  </div>
</div>

<!-- EMAIL PREVIEW -->
<div class="card" style="margin-top:24px;">
  <div class="card-header">
    <div class="card-title">Preview</div>
  </div>
  <div class="card-body" style="background:#f9f9f9;border-radius:10px;padding:20px;">
    <div style="background:#fff;padding:20px;border-radius:8px;border:1px solid var(--border);">
      <div style="margin-bottom:16px;">
        <strong style="font-size:14px;" id="previewSubject">Subject will appear here</strong>
      </div>
      <div style="font-size:13px;line-height:1.6;color:#555;" id="previewMessage">
        Your message will appear here...
      </div>
    </div>
  </div>
</div>
@endsection

<script>
let recipients = [];

function handleEmailInput(e) {
  if (e.key === 'Enter') {
    e.preventDefault();
    const email = document.getElementById('emailInput').value.trim();
    if (email && isValidEmail(email) && !recipients.includes(email)) {
      recipients.push(email);
      renderTags();
      document.getElementById('emailInput').value = '';
    } else if (!isValidEmail(email)) {
      toast('Invalid email address', 'error');
    }
  }
}

function renderTags() {
  const wrap = document.getElementById('tagWrap');
  const tagsHtml = recipients.map(email => `
    <span class="email-tag">
      ${email}
      <span style="cursor:pointer;" onclick="removeRecipient('${email}')">✕</span>
    </span>
  `).join('');
  
  const input = '<input type="text" id="emailInput" class="tag-input" placeholder="Add recipient email..." onkeydown="handleEmailInput(event)">';
  wrap.innerHTML = tagsHtml + input;
  document.getElementById('recipientsList').value = recipients.join(',');
}

function removeRecipient(email) {
  recipients = recipients.filter(e => e !== email);
  renderTags();
}

function isValidEmail(email) {
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function applyTemplate(type) {
  const templates = {
    welcome: {
      subject: 'Welcome to Glamour Cosmetics!',
      message: 'Thank you for joining our Glamour community!\n\nWe\'re excited to share exclusive products and offers with you. Start exploring our beautiful collection now.\n\nWith love,\nThe Glamour Team 💄'
    },
    order: {
      subject: 'Your Order Confirmation',
      message: 'Thank you for your order!\n\nYour order has been received and is being processed. You\'ll receive a tracking number via email once it ships.\n\nWith love,\nThe Glamour Team 💄'
    },
    promotion: {
      subject: 'Exclusive Offer Just for You!',
      message: 'We have something special just for you!\n\nEnjoy 20% off on your next purchase with code GLAMOUR20.\n\nOffer valid until end of month.\n\nShop now: [link]\n\nWith love,\nThe Glamour Team 💄'
    },
    custom: {
      subject: 'Custom Subject',
      message: 'Your custom message here...'
    }
  };

  if (templates[type]) {
    document.getElementById('subject').value = templates[type].subject;
    document.getElementById('message').value = templates[type].message;
    updatePreview();
  }
}

document.addEventListener('DOMContentLoaded', () => {
  document.getElementById('subject').addEventListener('input', updatePreview);
  document.getElementById('message').addEventListener('input', updatePreview);
});

function updatePreview() {
  document.getElementById('previewSubject').textContent = document.getElementById('subject').value || 'Subject will appear here';
  document.getElementById('previewMessage').innerHTML = (document.getElementById('message').value || 'Your message will appear here...').replace(/\n/g, '<br>');
}

function handleAttach(input) {
  if (input.files && input.files[0]) {
    const file = input.files[0];
    if (file.size > 5 * 1024 * 1024) {
      toast('File too large (max 5MB)', 'error');
      input.value = '';
    } else {
      toast('File selected: ' + file.name, 'success');
    }
  }
}

function validateEmailForm() {
  if (recipients.length === 0) {
    toast('Add at least one recipient', 'error');
    return false;
  }
  if (!document.getElementById('subject').value) {
    toast('Subject is required', 'error');
    return false;
  }
  if (!document.getElementById('message').value) {
    toast('Message is required', 'error');
    return false;
  }
  return true;
}

function saveDraft() {
  toast('Draft saved! 💾', 'success');
}
</script>

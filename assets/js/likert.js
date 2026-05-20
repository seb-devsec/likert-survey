jQuery(document).ready(function ($) {
  let isSubmitting = false;

  $('#likert-form').on('submit', function (e) {
    e.preventDefault();

    if (isSubmitting) return;

    const $form = $(this);
    const $button = $form.find('#likert-submit');
    const rating = $form.find('input[name="likert"]:checked').val();
    const postId = $form.data('post-id');
    const nonce = $form.find('input[name="likert_nonce"]').val();
    const $errorBox = $form.find('.likert-error');

    if (!rating) return;

    isSubmitting = true;
    $errorBox.remove();
    $button.prop('disabled', true).text(likert_ajax_object.sending || 'Sending...');

    const minDelay = new Promise(resolve => setTimeout(resolve, 2000));
    const ajaxCall = $.post(likert_ajax_object.ajax_url, {
      action: 'submit_likert',
      nonce: nonce,
      likert: rating,
      post_id: postId
    });

    Promise.all([ajaxCall, minDelay]).then(([response]) => {
      if (response.success) {
        $form.find('#likert-vote-id').val(response.data.vote_id);
        $form.find('fieldset').hide();
        $button.hide();
        $form.find('#likert-comment-stage').fadeIn();
      } else {
        $button.prop('disabled', false).text(likert_ajax_object.submit || 'Submit');
        $form.append('<div class="likert-error">' + (likert_ajax_object.error_prefix || 'Error: ') + response.data + '</div>');
      }
      isSubmitting = false;
    }).catch(() => {
      $button.prop('disabled', false).text(likert_ajax_object.submit || 'Submit');
      isSubmitting = false;
      $form.append('<div class="likert-error">' + (likert_ajax_object.error_unexpected || 'An unexpected error occurred. Please try again.') + '</div>');
    });
  });

  $('#likert-form').on('click', '#likert-submit-comment', function (e) {
    e.preventDefault();

    if (isSubmitting) return;

    const $form = $('#likert-form');
    const $commentButton = $(this);
    const commentText = $form.find('#likert-comment-text').val();
    const voteId = $form.find('#likert-vote-id').val();
    const nonce = $form.find('input[name="likert_nonce"]').val();
    const $errorBox = $form.find('.likert-error');

    if (!commentText.trim()) {
       $form.replaceWith('<div class="likert-thank-you">' + (likert_ajax_object.success_msg || 'Thank you for your feedback!') + '</div>');
       return;
    }

    isSubmitting = true;
    $errorBox.remove();
    $commentButton.prop('disabled', true).text(likert_ajax_object.saving || 'Saving...');

    const minDelayComment = new Promise(resolve => setTimeout(resolve, 1500));
    const ajaxCallComment = $.post(likert_ajax_object.ajax_url, {
      action: 'submit_likert_comment',
      nonce: nonce,
      vote_id: voteId,
      comment: commentText
    });

    Promise.all([ajaxCallComment, minDelayComment]).then(([response]) => {
      if (response.success) {
        $form.replaceWith('<div class="likert-thank-you">' + response.data + '</div>');
      } else {
        $commentButton.prop('disabled', false).text(likert_ajax_object.save || 'Save');
        $form.append('<div class="likert-error">' + (likert_ajax_object.error_prefix || 'Error: ') + response.data + '</div>');
      }
      isSubmitting = false;
    }).catch(() => {
      $commentButton.prop('disabled', false).text(likert_ajax_object.save || 'Save');
      isSubmitting = false;
      $form.append('<div class="likert-error">' + (likert_ajax_object.error_unexpected || 'An unexpected error occurred. Please try again.') + '</div>');
    });
  });
});

const radios = document.querySelectorAll('input[name="likert"]');
radios.forEach(radio => {
  radio.addEventListener('change', () => {
    radios.forEach(r => r.closest('.likert-form-item')?.classList.remove('selected'));
    radio.closest('.likert-form-item')?.classList.add('selected');
  });
});
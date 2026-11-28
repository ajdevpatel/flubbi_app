document.addEventListener("DOMContentLoaded", function () {

	var ID_PATTERN = /^(?:https?:\/\/)?(?:www\.|m\.)?(?:youtu\.be\/|youtube(?:-nocookie)?\.com\/(?:shorts\/|embed\/|live\/|watch\?(?:.*&)?v=))([A-Za-z0-9_-]{11})(?![A-Za-z0-9_-])/i;

	function refreshPreview($form) {
		var url = $.trim($form.find(".js-video-url").val());
		var type = $form.find(".js-video-type").val();
		var match = url.match(ID_PATTERN);
		var $box = $form.find(".js-video-preview");

		$box.toggleClass("is-vertical", "short" === type || ("long" !== type && -1 !== url.indexOf("/shorts/")));

		if (!match) {
			$box.removeData("video").html('<div class="vg-preview__empty">Paste a YouTube link to see the preview.</div>');
			return;
		}

		if ($box.data("video") !== match[1]) {
			$box.data("video", match[1]).html(
				'<iframe src="https://www.youtube-nocookie.com/embed/' + match[1] + '?rel=0" title="Video preview" ' +
				'allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" ' +
				'referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>'
			);
		}
	}

	$(".js-video-guide-form").each(function () {
		refreshPreview($(this));
	});

	$(document).on("input change", ".js-video-url, .js-video-type", function () {
		refreshPreview($(this).closest("form"));
	});

	$(document).on("submit", ".js-video-guide-form", function (e) {
		e.preventDefault();
		var $form = $(this);

		if (!$.trim($form.find(".js-video-url").val()).match(ID_PATTERN)) {
			Notify("Please enter a valid YouTube video link.");
			return;
		}

		loadLoader("on");
		$.ajax({
			type: "POST",
			url: $form.attr("action"),
			data: new FormData(this),
			dataType: "json",
			contentType: false,
			cache: false,
			processData: false,
			success: function (xhr) {
				loadLoader();
				if (xhr.message) {
					Notify(xhr.message, "success");
				}
			},
			error: function (xhr) {
				ajaxResponseFailure(xhr);
			}
		});
	});

});

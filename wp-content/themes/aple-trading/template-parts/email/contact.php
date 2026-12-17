<!doctype html>
<html lang="en">
<head><meta charset="UTF-8"><title>New APLE Trading Thai inquiry</title></head>
<body style="margin:0;padding:24px;background:#f3f4f8;color:#191c35;font:16px/1.5 Arial,sans-serif;">
	<div style="max-width:600px;margin:auto;background:#fff;">
		<div style="padding:24px;background:#191c35;color:#fff;">
			<p style="margin:0 0 6px;">APLE Trading Thai</p>
			<h1 style="margin:0;font-size:24px;">New contact inquiry</h1>
		</div>
		<div style="padding:24px;overflow-wrap:anywhere;">
			<p style="margin:0 0 8px;"><strong>Assigned to:</strong> <?php echo esc_html( $route['contact'] ); ?></p>
			<p style="margin:0 0 8px;"><strong>Inquiry language:</strong> <?php echo esc_html( $route['language'] ); ?></p>
			<p style="margin:0 0 8px;"><strong>Name:</strong> <?php echo esc_html( $fields['name'] ); ?></p>
			<p style="margin:0 0 8px;"><strong>Email:</strong> <?php echo esc_html( $fields['email'] ); ?></p>
			<p style="margin:0 0 16px;"><strong>Topic:</strong> <?php echo esc_html( $fields['topic'] ); ?></p>
			<h2 style="border-top:1px solid #dedfea;padding-top:16px;font-size:18px;">Message</h2>
			<p style="margin:0;" dir="auto"><?php echo nl2br( esc_html( $fields['message'] ) ); ?></p>
		</div>
	</div>
</body>
</html>

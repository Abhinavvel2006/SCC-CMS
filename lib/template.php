<?php

function seo_context(string $title, string $description = '', string $path = '', bool $indexable = true): array
{
    $description = trim(preg_replace('/\s+/', ' ', $description));
    if ($description === '') {
        $description = 'Scott Christian College (Autonomous), Nagercoil, offers undergraduate and postgraduate programmes and a student-focused campus experience.';
    }
    if (strlen($description) > 160) {
        $description = rtrim(substr($description, 0, 157)) . '...';
    }

    $host = strtolower(trim((string) ($_SERVER['HTTP_HOST'] ?? 'localhost')));
    $host = preg_replace('/[^a-z0-9.\-\[\]:]/', '', $host) ?: 'localhost';
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';

    if ($path === '') {
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    } else {
        $path = parse_url($path, PHP_URL_PATH) ?: '/';
    }
    $path = '/' . ltrim($path, '/');
    $base = defined('APP_BASE') ? APP_BASE : '';
    if ($base !== '' && $path !== $base && !str_starts_with($path, $base . '/')) {
        $path = $base . $path;
    }
    $canonical = $scheme . '://' . $host . ($path === '/' ? '/' : rtrim($path, '/'));

    $imagePath = $base . '/static/images/logo.png';
    return [
        'title' => $title,
        'description' => $description,
        'canonical' => $canonical,
        'robots' => $indexable ? 'index, follow, max-image-preview:large' : 'noindex, nofollow',
        'og_type' => 'website',
        'og_image' => $scheme . '://' . $host . $imagePath,
    ];
}

function template_route(string $name, array $args = []): string
{
    $base = defined('APP_BASE') ? APP_BASE : '';
    $segment = static fn($value): string => rawurlencode((string) $value);
    $id = static function (string $key) use ($args): string {
        $value = trim((string) ($args[$key] ?? ''));
        if ($value === '') {
            throw new InvalidArgumentException('A required route parameter is missing.');
        }
        return rawurlencode($value);
    };

    $path = match ($name) {
        'index' => $base . '/',
        'home_section' => $base . '/#' . $segment($args['section'] ?? 'home'),
        'admission' => $base . '/admission',
        'student_login_page' => $base . '/student-login',
        'student_profile_page' => $base . '/student',
        'student_logout' => $base . '/student-logout',
        'student_setup_page' => $base . '/account/setup',
        'staff_login_page' => $base . '/staff-login',
        'staff_profile_page' => $base . '/staff',
        'staff_logout' => $base . '/staff-logout',
        'admin_login_page' => $base . '/admin-login',
        'admin_dashboard' => $base . '/admin',
        'admin_logout' => $base . '/admin-logout',
        'admin_student_admission_page' => $base . '/student_admission',
        'admin_accept_application_page' => $base . '/admin/applications/' . $id('application_id') . '/accept',
        'admin_reject_application_page' => $base . '/admin/applications/' . $id('application_id') . '/reject',
        'admin_student_edit_page' => $base . '/admin/students/' . $id('student_id') . '/edit',
        'admin_student_update_page' => $base . '/admin/students/' . $id('student_id') . '/update',
        'admin_student_discontinue_page' => $base . '/admin/students/' . $id('student_id') . '/discontinue',
        'admin_student_setup_link_page' => $base . '/admin/students/' . $id('student_id') . '/setup-link',
        'admin_college_update_delete_page' => $base . '/admin/college-updates/' . $id('update_id') . '/delete',
        'college_update_create' => $base . '/admin/college-updates',
        'staff_account_create' => $base . '/admin/staff-account',
        'principal_information_update' => $base . '/admin/principal-information',
        'department_create' => $base . '/admin/departments',
        'department_update' => $base . '/admin/departments/' . $id('department_id') . '/update',
        'staff_account_update' => $base . '/admin/staff/' . $id('staff_id') . '/update',
        'staff_account_reset_password' => $base . '/admin/staff/' . $id('staff_id') . '/reset-password',
        'staff_account_activate' => $base . '/admin/staff/' . $id('staff_id') . '/activate',
        'staff_account_deactivate' => $base . '/admin/staff/' . $id('staff_id') . '/deactivate',
        'leadership_page' => $base . '/leadership',
        'administration_page' => $base . '/administration',
        'read_more_page' => $base . '/read-more',
        'college_info_page' => $base . '/college/' . $segment($args['page'] ?? 'about'),
        'static' => $base . '/static/' . implode('/', array_map($segment, explode('/', trim((string) ($args['filename'] ?? ''), '/')))),
        default => throw new InvalidArgumentException('Unknown route name: ' . $name),
    };

    $query = [];
    if ($name === 'admin_dashboard' && !empty($args['section'])) {
        $query['section'] = $args['section'];
    } elseif ($name === 'student_setup_page' && !empty($args['token'])) {
        $query['token'] = $args['token'];
    } elseif ($name === 'leadership_page' && !empty($args['desk'])) {
        $query['desk'] = $args['desk'];
    } elseif ($name === 'administration_page' && !empty($args['section'])) {
        $query['section'] = $args['section'];
    } elseif ($name === 'read_more_page' && !empty($args['topic'])) {
        $query['topic'] = $args['topic'];
    }

    return $query === [] ? $path : $path . '?' . http_build_query($query, '', '&', PHP_QUERY_RFC3986);
}

function template_resolve($context, string $expression)
{
    $expression = trim($expression);
    if ($expression === 'True') {
        return true;
    }
    if ($expression === 'False') {
        return false;
    }
    if (preg_match('/^([\'"])(.*)\1$/s', $expression, $match)) {
        return $match[2];
    }
    if (preg_match('/^([\w.]+)\s+or\s+(.*)$/', $expression, $match)) {
        $value = template_resolve($context, $match[1]);
        return $value ?: template_resolve($context, $match[2]);
    }
    $expression = preg_replace('/\|string$/', '', trim($expression));

    if (str_contains($expression, '[') && preg_match('/^([A-Za-z_]\w*)\[([\'"])(.*)\2\]$/', $expression, $match)) {
        $root = $context[$match[1]] ?? null;
        return is_array($root) ? ($root[$match[3]] ?? null) : null;
    }

    $parts = explode('.', $expression);
    $value = $context;
    foreach ($parts as $part) {
        if (is_array($value) && array_key_exists($part, $value)) {
            $value = $value[$part];
        } elseif (is_object($value) && property_exists($value, $part)) {
            $value = $value->$part;
        } else {
            $value = null;
            break;
        }
    }
    return $value;
}

function template_value($context, string $expression): string
{
    $expression = trim($expression);
    if (preg_match('/^url_for\((.+)\)$/', $expression, $match)) {
        $arguments = template_url_args($match[1], $context);
        return template_route($arguments['_name'], $arguments);
    }
    return (string) template_resolve($context, $expression);
}

function template_url_args(string $source, array $context): array
{
    $source = trim($source);
    if (!preg_match('/^([\'"])(.*?)\1/', $source, $nameMatch)) {
        return ['_name' => 'index'];
    }
    $name = $nameMatch[2];
    $args = ['_name' => $name];

    if (preg_match_all('/([A-Za-z_]\w*)\s*=\s*([\'"])(.*?)\2/', substr($source, strlen($nameMatch[0])), $matches, PREG_SET_ORDER)) {
        foreach ($matches as $match) {
            $args[$match[1]] = $match[3];
        }
    }
    $argumentSource = substr($source, strlen($nameMatch[0]));
    if (preg_match_all('/([A-Za-z_]\w*)\s*=\s*([A-Za-z_]\w*(?:\.[A-Za-z_]\w*)*)/', $argumentSource, $dynamicMatches, PREG_SET_ORDER)) {
        foreach ($dynamicMatches as $match) {
            $args[$match[1]] = template_resolve($context, $match[2]);
        }
    }
    return $args;
}

function template_evaluate(array $context, string $expression): bool
{
    $expression = trim(preg_replace('/\|string$/', '', $expression));
    if (str_contains(strtolower($expression), ' or ')) {
        foreach (preg_split('/\s+or\s+/i', $expression) as $part) {
            if (template_evaluate($context, $part)) {
                return true;
            }
        }
        return false;
    }
    if (str_contains(strtolower($expression), ' and ')) {
        foreach (preg_split('/\s+and\s+/i', $expression) as $part) {
            if (!template_evaluate($context, $part)) {
                return false;
            }
        }
        return true;
    }
    foreach (['==', '!='] as $operator) {
        if (str_contains($expression, $operator)) {
            [$left, $right] = array_map('trim', explode($operator, $expression, 2));
            $leftValue = template_resolve($context, $left);
            $rightValue = template_resolve($context, $right);
            return $operator === '==' ? $leftValue == $rightValue : $leftValue != $rightValue;
        }
    }
    return (bool) template_resolve($context, $expression);
}

function template_process(string $text, array $context): string
{
    while (preg_match('/\{%\s*for\s+([A-Za-z_]\w*)\s+in\s+([A-Za-z_][\w.]*)\s*%\}/', $text, $match, PREG_OFFSET_CAPTURE)) {
        $tagStart = $match[0][1];
        $tagText = $match[0][0];
        $end = template_find_tag($text, '{% endfor %}', $tagStart + strlen($tagText));
        if ($end === null) {
            break;
        }
        $bodyStart = $tagStart + strlen($tagText);
        $body = substr($text, $bodyStart, $end - $bodyStart);
        $itemName = $match[1][0];
        $collectionName = $match[2][0];
        $collection = template_resolve($context, $collectionName);
        $rendered = '';
        if (is_array($collection)) {
            $loopIndex = 0;
            foreach ($collection as $item) {
                $loopIndex++;
                $child = $context;
                $child[$itemName] = $item;
                $child['loop'] = ['index' => $loopIndex];
                $rendered .= template_process($body, $child);
            }
        }
        $text = substr($text, 0, $tagStart) . $rendered . substr($text, $end + strlen('{% endfor %}'));
    }

    while (preg_match('/\{%\s*if\s+(.+?)\s*%\}/s', $text, $match, PREG_OFFSET_CAPTURE)) {
        $tagStart = $match[0][1];
        $tagText = $match[0][0];
        $expression = $match[1][0];
        $end = template_find_if($text, $tagStart + strlen($tagText));
        if ($end === null) {
            break;
        }
        $body = substr($text, $tagStart + strlen($tagText), $end['end'] - $tagStart - strlen($tagText));
        $elseBody = '';
        if ($end['else'] !== null) {
            $elseBody = substr($text, $end['else'] + strlen('{% else %}'), $end['end'] - $end['else'] - strlen('{% else %}'));
            $body = substr($text, $tagStart + strlen($tagText), $end['else'] - $tagStart - strlen($tagText));
        }
        $rendered = template_evaluate($context, $expression) ? template_process($body, $context) : template_process($elseBody, $context);
        $text = substr($text, 0, $tagStart) . $rendered . substr($text, $end['end'] + strlen('{% endif %}'));
    }

    $text = preg_replace('/\{%[^%]*%\}/', '', $text);
    $text = preg_replace_callback('/\{\{\s*(.*?)\s*\}\}/s', function ($match) use ($context) {
        return e(template_value($context, $match[1]));
    }, $text);
    return $text;
}

function template_find_tag(string $text, string $tag, int $offset): ?int
{
    $position = strpos($text, $tag, $offset);
    return $position === false ? null : $position;
}

function template_find_if(string $text, int $offset): ?array
{
    $depth = 1;
    $else = null;
    $position = $offset;
    while (preg_match('/\{%\s*(if\b|endif|else)\b[^%]*%\}/', substr($text, $position), $match, PREG_OFFSET_CAPTURE)) {
        $tag = $match[0][0];
        $tagOffset = $position + $match[0][1];
        if (preg_match('/\{%\s*if\b/', $tag)) {
            $depth++;
        } elseif (preg_match('/\{%\s*else\s*%\}/', $tag) && $depth === 1) {
            $else = $tagOffset;
        } elseif (preg_match('/\{%\s*endif\s*%\}/', $tag)) {
            $depth--;
            if ($depth === 0) {
                return ['end' => $tagOffset, 'else' => $else];
            }
        }
        $position = $tagOffset + strlen($tag);
    }
    return null;
}

function render_template(string $path, array $context = []): void
{
    $template = file_get_contents($path);
    if ($template === false) {
        http_response_code(500);
        echo 'Template could not be loaded.';
        return;
    }

    if (str_contains($template, '{% with messages')) {
        $template = str_replace(
            "{% with messages = get_flashed_messages(with_categories=true) %}",
            "{% if flashes %}",
            $template
        );
        $template = str_replace("{% endwith %}", "{% endif %}", $template);
    }

    $context = array_merge([
        'csrf_token' => function_exists('csrf_token') ? csrf_token() : '',
        'app_base' => defined('APP_BASE') ? APP_BASE : '',
        'app_env' => defined('APP_ENV') ? APP_ENV : 'development',
        'current_year' => date('Y'),
    ], $context);

    $partials = [
        '<!-- shared-site-navigation -->' => __DIR__ . '/../templates/user/site-navigation.php',
        '<!-- shared-site-navigation-scripts -->' => __DIR__ . '/../templates/user/site-navigation-scripts.php',
        '<!-- shared-site-footer -->' => __DIR__ . '/../templates/user/site-footer.php',
    ];
    foreach ($partials as $marker => $partialPath) {
        if (!str_contains($template, $marker)) {
            continue;
        }
        $partial = file_get_contents($partialPath);
        if ($partial !== false) {
            $template = str_replace($marker, template_process($partial, $context), $template);
        }
    }

    echo template_process($template, $context);
}

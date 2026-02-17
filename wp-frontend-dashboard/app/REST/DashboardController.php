<?php

namespace WPFD\REST;

class DashboardController {
    public function register() {
        $namespace = 'wpfd/v1';

        register_rest_route($namespace, '/dashboard/overview', [
            'methods' => 'GET',
            'callback' => [$this, 'get_overview'],
            'permission_callback' => [$this, 'dashboard_permission'],
        ]);

        register_rest_route($namespace, '/dashboard/search', [
            'methods' => 'GET',
            'callback' => [$this, 'search'],
            'permission_callback' => [$this, 'dashboard_permission'],
        ]);
    }

    public function dashboard_permission() {
        if (!is_user_logged_in()) {
            return false;
        }

        if (is_multisite() && !is_user_member_of_blog(get_current_user_id(), get_current_blog_id())) {
            return false;
        }

        return current_user_can('read');
    }

    public function get_overview() {
        $posts_count = wp_count_posts('post');
        $pages_count = wp_count_posts('page');

        $recent_posts_query = new \WP_Query([
            'post_type' => 'post',
            'post_status' => ['publish', 'draft', 'pending', 'private', 'future'],
            'posts_per_page' => 5,
            'orderby' => 'date',
            'order' => 'DESC',
        ]);

        $recent_posts = array_map(function($post) {
            return [
                'id' => $post->ID,
                'title' => get_the_title($post),
                'status' => $post->post_status,
                'date' => $post->post_date,
                'author' => get_the_author_meta('display_name', (int) $post->post_author),
            ];
        }, $recent_posts_query->posts);

        wp_reset_postdata();

        $media_count = wp_count_attachments();
        $users_count = count_users();

        return [
            'stats' => [
                'posts' => (int) ($posts_count->publish ?? 0) + (int) ($posts_count->draft ?? 0),
                'pages' => (int) ($pages_count->publish ?? 0) + (int) ($pages_count->draft ?? 0),
                'media' => (int) ($media_count->inherit ?? 0),
                'users' => (int) ($users_count['total_users'] ?? 0),
            ],
            'recent_posts' => $recent_posts,
        ];
    }

    public function search($request) {
        $query = sanitize_text_field($request->get_param('q') ?: '');
        $limit = max(1, min(15, intval($request->get_param('limit') ?: 8)));

        if ($query === '') {
            return [
                'query' => '',
                'posts' => [],
                'pages' => [],
                'media' => [],
                'users' => [],
            ];
        }

        $posts = get_posts([
            'post_type' => 'post',
            'post_status' => ['publish', 'draft', 'pending', 'private', 'future'],
            's' => $query,
            'numberposts' => $limit,
            'orderby' => 'date',
            'order' => 'DESC',
        ]);

        $pages = get_posts([
            'post_type' => 'page',
            'post_status' => ['publish', 'draft', 'pending', 'private', 'future'],
            's' => $query,
            'numberposts' => $limit,
            'orderby' => 'date',
            'order' => 'DESC',
        ]);

        $media_query = new \WP_Query([
            'post_type' => 'attachment',
            'post_status' => 'inherit',
            's' => $query,
            'posts_per_page' => $limit,
            'orderby' => 'date',
            'order' => 'DESC',
        ]);

        $users = get_users([
            'search' => '*' . $query . '*',
            'search_columns' => ['user_login', 'display_name', 'user_email'],
            'number' => $limit,
        ]);

        return [
            'query' => $query,
            'posts' => array_map(function($post) {
                return [
                    'id' => $post->ID,
                    'title' => get_the_title($post),
                    'status' => $post->post_status,
                    'date' => $post->post_date,
                    'url' => '/dashboard/posts/' . $post->ID,
                ];
            }, $posts),
            'pages' => array_map(function($page) {
                return [
                    'id' => $page->ID,
                    'title' => get_the_title($page),
                    'status' => $page->post_status,
                    'date' => $page->post_date,
                    'url' => '/dashboard/pages/' . $page->ID,
                ];
            }, $pages),
            'media' => array_map(function($media) {
                return [
                    'id' => $media->ID,
                    'title' => get_the_title($media),
                    'mime_type' => $media->post_mime_type,
                    'date' => $media->post_date,
                    'url' => '/dashboard/media',
                ];
            }, $media_query->posts),
            'users' => array_map(function($user) {
                return [
                    'id' => $user->ID,
                    'name' => $user->display_name,
                    'email' => $user->user_email,
                    'url' => '/dashboard/users',
                ];
            }, $users),
        ];
    }
}

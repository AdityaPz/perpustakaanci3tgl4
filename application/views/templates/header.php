<?php
// filepath: c:\laragon\www\perpustakaanci3\application\views\templates\header.php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= isset($title) ? htmlspecialchars($title) : 'Perpustakaan'; ?></title>

  <!-- jQuery (wajib untuk Semantic UI) -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <!-- Semantic UI CDN -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/semantic-ui@2.5.0/dist/semantic.min.css">
  <script src="https://cdn.jsdelivr.net/npm/semantic-ui@2.5.0/dist/semantic.min.js"></script>

  <style>
    /* spacing wrapper sederhana supaya mirip layout sebelumnya */
    .page-wrap { padding: 16px; }
  </style>
</head>
<body>
<div class="page-wrap">
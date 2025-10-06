<?php

// auth.php
require_once __DIR__."/config.php";

function isLoggedIn(){ return !empty($_SESSION['user_id']); }
function isAdmin(){ return isset($_SESSION['role']) && $_SESSION['role']==='admin'; }
function requireLogin(){ if(!isLoggedIn()){ header("Location: login.php"); exit; } }

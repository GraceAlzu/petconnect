import { supabaseClient } from "./supabase.js";

async function requireAuth() {
  const { data } = await supabaseClient.auth.getUser();

  if (!data.user) {
    window.location.href = "login.html";
  }
}

requireAuth();

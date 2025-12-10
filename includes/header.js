// includes/header.js
import { supabaseClient } from "./supabase.js";

export async function loadHeader() {
  const target = document.getElementById("header");
  if (!target) {
    console.warn("⚠ No se encontró el div #header");
    return;
  }

  try {
    // IMPORTANTE: ruta relativa al HTML, no al JS
    const resp = await fetch("./includes/header.html");
    if (!resp.ok) throw new Error("No se pudo cargar header.html");

    const html = await resp.text();

    // Inyectamos el header DENTRO del div
    target.innerHTML = html;
  } catch (err) {
    console.error("Error cargando el header:", err);
    return;
  }

  // Una vez inyectado el HTML, iniciamos la lógica
  try {
    await iniciarHeader();
  } catch (err) {
    console.error("Error en iniciarHeader:", err);
  }
}

/*******************************
 * INICIAR HEADER
 *******************************/
async function iniciarHeader() {
  let sessionUser = null;

  try {
    const { data, error } = await supabaseClient.auth.getUser();
    if (error) throw error;
    sessionUser = data?.user ?? null;
  } catch (err) {
    console.warn("No se pudo obtener usuario de Supabase:", err);
  }

  const menuInvitado = document.getElementById("menuInvitado");
  const menuUsuario  = document.getElementById("menuUsuario");
  const nombreUsuario = document.getElementById("nombreUsuario");
  const avatarLetra   = document.getElementById("avatarLetra");
  const logoutBtn     = document.getElementById("logoutBtn");

  // Si no hay usuario logueado → mostrar menú invitado
  if (!sessionUser) {
    if (menuInvitado) menuInvitado.classList.remove("hidden");
    if (menuUsuario)  menuUsuario.classList.add("hidden");
    return;
  }

  // Hay usuario → mostrar menú usuario
  if (menuInvitado) menuInvitado.classList.add("hidden");
  if (menuUsuario)  menuUsuario.classList.remove("hidden");

  // Cargar datos desde tabla "usuarios"
  try {
    const { data: usuario, error } = await supabaseClient
      .from("usuarios")
      .select("*")
      .eq("id", sessionUser.id)
      .single();

    if (error) throw error;

    if (usuario) {
      if (nombreUsuario) {
        nombreUsuario.textContent = usuario.nombre ?? "Usuario";
      }
      if (avatarLetra && usuario.nombre) {
        avatarLetra.textContent = usuario.nombre.charAt(0).toUpperCase();
      }
    }
  } catch (err) {
    console.warn("No se pudo cargar datos del usuario:", err);
  }

  // Logout
  if (logoutBtn) {
    logoutBtn.addEventListener("click", async () => {
      try {
        await supabaseClient.auth.signOut();
      } catch (err) {
        console.error("Error al cerrar sesión:", err);
      } finally {
        window.location.href = "login.html";
      }
    });
  }
}

/********************************
 * AUTO-INICIALIZAR AL CARGAR
 ********************************/
document.addEventListener("DOMContentLoaded", () => {
  loadHeader();
});

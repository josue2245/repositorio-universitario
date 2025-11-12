// Chatbot simple para navegación local
(function(){
  const qs = (s,el=document)=>el.querySelector(s);
  const qsa = (s,el=document)=>[...el.querySelectorAll(s)];

  const toggleBtn = qs('.chatbot-toggle');
  const wnd = qs('.chatbot-window');
  const closeBtn = qs('.chatbot-close');
  const form = qs('#chatbotForm');
  const input = qs('#chatbotInput');
  const msgs = qs('#chatbotMessages');
  const quick = qs('#chatbotQuick');
  // Detectar idioma del navegador y persistir preferencia
  function mapLang(l){
    l = (l||'').toLowerCase();
    if (l.startsWith('en')) return 'en';
    if (l.startsWith('pt')) return 'pt';
    if (l.startsWith('fr')) return 'fr';
    return 'es';
  }
  let chatLang = sessionStorage.getItem('cb_lang') || mapLang(navigator.language || navigator.userLanguage);
  function setChatLang(l){ chatLang = l; try{ sessionStorage.setItem('cb_lang', l); }catch{} }

  // Detección explícita de solicitud de idioma en el texto del usuario
  function detectRequestedLang(text){
    if(!text) return null;
    let t = (''+text).toLowerCase();
    // quitar acentos
    try { t = t.normalize('NFD').replace(/[\u0300-\u036f]/g,''); } catch {}
    const patterns = {
      en: [' in english',' en ingles',' speak in english',' speak english',' answer in english',' responde en english',' habla en english'],
      pt: [' em portugues',' in portuguese',' fala portugues',' falar portugues',' responder em portugues',' responde em portugues'],
      fr: [' en frances',' en francais',' in french',' parle francais',' repond en francais',' reponds en francais',' parle en francais'],
      es: [' en espanol',' in spanish',' habla espanol',' responde en espanol']
    };
    for (const code of Object.keys(patterns)){
      for (const p of patterns[code]){
        if (t.includes(p)) return code;
      }
    }
    return null;
  }

  // Detección automática del idioma por el contenido del mensaje
  function detectMessageLang(text){
    if(!text) return null;
    let t = ' '+(''+text).toLowerCase()+' ';
    try { t = t.normalize('NFD').replace(/[\u0300-\u036f]/g,''); } catch {}
    const scores = { es:0, en:0, pt:0, fr:0 };
    const dict = {
      es:[' hola ',' que ',' como ',' gracias ',' por favor ',' menu ',' tesis ',' autor ',' autores ',' nuevas ',' proyecto ',' buscar ',' catalogo ',' iniciar sesion ',' contacto '],
      en:[' hello ',' hi ',' thanks ',' please ',' thesis ',' theses ',' author ',' authors ',' search ',' catalog ',' login ',' contact ',' home '],
      pt:[' ola ',' obrigado ',' por favor ',' voce ',' voce ',' tese ',' teses ',' autor ',' autores ',' pesquisar ',' catalogo ',' entrar ',' contato '],
      fr:[' bonjour ',' salut ',' merci ',' s il ',' vous ',' these ',' thèse ',' auteur ',' auteurs ',' recherche ',' catalogue ',' connexion ',' contact ']
    };
    for (const code in dict){
      for (const w of dict[code]){ if (t.includes(w)) scores[code]++; }
    }
    let best = 'es';
    let max = -1;
    for (const k in scores){ if (scores[k] > max){ max = scores[k]; best = k; } }
    return max>0 ? best : null;
  }

  // Historial conversacional en sessionStorage (ligero)
  let history = [];
  try {
    const saved = sessionStorage.getItem('cb_history');
    if (saved) history = JSON.parse(saved);
  } catch {}

  function persistHistory(){
    try { sessionStorage.setItem('cb_history', JSON.stringify(history.slice(-12))); } catch {}
  }

  function open() { wnd.setAttribute('aria-hidden','false'); input?.focus(); renderQuick(); }
  function close() { wnd.setAttribute('aria-hidden','true'); }

  toggleBtn.addEventListener('click', ()=>{
    const hidden = wnd.getAttribute('aria-hidden') !== 'false';
    hidden ? open() : close();
  });
  closeBtn?.addEventListener('click', close);

  function addMsg(text, who='bot'){
    const div = document.createElement('div');
    div.className = `msg ${who}`;
    div.textContent = text;
    msgs.appendChild(div);
    msgs.scrollTop = msgs.scrollHeight;
    if (who === 'user') history.push({ role: 'user', content: text });
    else if (who === 'bot') history.push({ role: 'assistant', content: text });
    persistHistory();
  }

  const routes = [
    { key:['catalogo','tesis','buscar'], url:'catalogo.php', label:'Catálogo de Tesis' },
    { key:['autor','autores'], url:'autores.php', label:'Autores' },
    { key:['tema','temas'], url:'temas.php', label:'Temas de Investigación' },
    { key:['nueva','nuevas','publicaciones'], url:'nuevas.php', label:'Nuevas Publicaciones' },
    { key:['proyecto','proyectos','investigación'], url:'proyectos.php', label:'Proyectos' },
    { key:['revista','revistas'], url:'revistas.php', label:'Revistas Académicas' },
    { key:['conferencia','conferencias','eventos'], url:'conferencias.php', label:'Conferencias' },
    { key:['contacto','contactar','correo'], url:'contactos.php', label:'Contacto' },
    { key:['iniciar','login','sesion','sesión','entrar'], url:'/repositorio/vista/login.php', label:'Iniciar sesión' },
    { key:['inicio','home'], url:'menu.php', label:'Inicio' }
  ];

  function matchRoute(text){
    const t = text.toLowerCase();
    return routes.find(r=>r.key.some(k=>t.includes(k)));
  }

  form?.addEventListener('submit', (e)=>{
    e.preventDefault();
    const val = input.value.trim();
    if(!val) return;

    // Detectar idioma por contenido y por solicitud explícita
    const auto = detectMessageLang(val);
    const req = detectRequestedLang(val);
    const newLang = req || auto;
    if (newLang && newLang !== chatLang) setChatLang(newLang);

    addMsg(val,'user');
    input.value='';

    const r = matchRoute(val);
    if(r){
      // localización simple de la frase
      const carry = { es:'Te llevo a', en:'Taking you to', pt:'Levando você para', fr:'Je vous emmène à' };
      addMsg(`${carry[chatLang]||carry.es} ${r.label}...`);
      setTimeout(()=>{ window.location.href = r.url; }, 700);
    } else {
      askAI(val);
    }
  });

  // --- Integración con IA con historial ---
  async function askAI(userText){
    const typing = document.createElement('div');
    typing.className = 'msg bot';
    // texto de "escribiendo" localizado
    const typingTxt = { es:'Escribiendo...', en:'Typing...', pt:'Digitando...', fr:'Saisie...' };
    typing.textContent = typingTxt[chatLang] || typingTxt.es;
    msgs.appendChild(typing);
    msgs.scrollTop = msgs.scrollHeight;

    try {
      const res = await fetch('/repositorio/controlador/chatbot_endpoint.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ message: userText, history: history.slice(-10), lang: chatLang || 'auto' })
      });
      const data = await res.json();
      typing.remove();
      if(data && data.reply){
        addMsg(data.reply, 'bot');
      } else {
        const errTxt = { es:'No pude obtener respuesta en este momento. Intenta de nuevo.', en:'I could not get a response. Please try again.', pt:'Não consegui obter resposta. Tente novamente.', fr:"Je n'ai pas pu obtenir de réponse. Réessayez." };
        addMsg(errTxt[chatLang]||errTxt.es, 'bot');
      }
    } catch (err){
      typing.remove();
      const netTxt = { es:'Ocurrió un error de conexión. Reintenta más tarde.', en:'A network error occurred. Try again later.', pt:'Ocorreu um erro de conexão. Tente novamente mais tarde.', fr:"Une erreur réseau s'est produite. Réessayez plus tard." };
      addMsg(netTxt[chatLang]||netTxt.es, 'bot');
    }
  }

  function renderQuick(){
    if(!quick) return;
    quick.innerHTML = '';
    const labels = {
      es:['Catálogo','Autores','Temas','Nuevas','Proyectos','Contacto','Iniciar sesión'],
      en:['Catalog','Authors','Topics','Latest','Projects','Contact','Log in'],
      pt:['Catálogo','Autores','Temas','Novas','Projetos','Contato','Entrar'],
      fr:['Catalogue','Auteurs','Thèmes','Nouveautés','Projets','Contact','Connexion']
    };
    (labels[chatLang]||labels.es).forEach(txt=>{
      const b = document.createElement('button');
      b.type='button';
      b.className='quick-chip';
      b.textContent = txt;
      b.addEventListener('click', ()=>{
        const r = matchRoute(txt);
        if(r){ window.location.href = r.url; }
      });
      quick.appendChild(b);
    });
  }
})();

//Array de objetos 'articulos'
 //Representa la base de datos de entradas del blog JaceFit

const articulos = [
  {
    id: 1,
    titulo: "5 ejercicios clave para espalda",
    resumen: "Optimiza tu entrenamiento con estos movimientos esenciales...",
    categoria: "entrenamiento",
    imagen: "imagenes/entrada1.webp",
    fecha: "12 de Abril, 2026",
    autor: "JaceFit",
    contenido: `
    <p class="intro">¿Quieres una espalda ancha y potente? He diseñado esta rutina optimizada con los 5 movimientos más efectivos para transformar tu entrenamiento. No se trata solo de mover kilos, sino de cómo los mueves.</p>
      <p>Para lograr un desarrollo completo, no basta con tirar peso; hay que entender la biomecánica. La espalda es un grupo muscular complejo que requiere ataques desde diferentes ángulos para trabajar dorsales, trapecios y romboides.</p>
      
      <h2>1. Jalón al pecho (Énfasis en Amplitud)</h2>
      <p>Es el ejercicio fundamental para desarrollar el dorsal ancho y lograr esa deseada forma en "V". Realiza 4 series de 10-12 repeticiones.</p>
      <p><strong>Clave técnica:</strong> Saca pecho y evita balancear el torso. La clave está en la depresión escapular antes de iniciar el tirón.</p>
      <div class="consejo"><strong>💡 Consejo JaceFit:</strong> No agarres la barra con demasiada fuerza; imagina que tus manos son simples ganchos y que el movimiento nace desde los codos.</div>

      <h2>2. Remo con barra (Énfasis en Grosor)</h2>
      <p>Si buscas una espalda densa y gruesa desde una vista lateral, el remo con barra es obligatorio. Trabaja toda la cadena posterior.</p>
      <p><strong>Ejecución:</strong> Mantén el torso a 45 grados, rodillas ligeramente flexionadas y tira de la barra hacia tu ombligo, no hacia el pecho, para mantener la tensión en los dorsales bajos.</p>

      <h2>3. Remo unilateral con mancuerna</h2>
      <p>Clave para corregir asimetrías. Al trabajar cada brazo por separado, aseguras que el lado fuerte no compense al débil, permitiendo un mayor rango de recorrido y una contracción más profunda.</p>

      <h2>4. Pull-over en polea alta</h2>
      <p>Este es un ejercicio de aislamiento perfecto para terminar de "quemar" el dorsal sin cansar los bíceps. Es ideal como finalizador metabólico.</p>
      <p><strong>Técnica:</strong> Mantén los brazos casi rectos (ligera flexión de codo) y lleva la barra hasta tus muslos apretando el dorsal en la parte baja durante un segundo.</p>

      <h2>5. Extensiones lumbares</h2>
      <p>Una espalda fuerte necesita una base sólida. Las extensiones en banco a 45 grados fortalecerán tus erectores espinales, protegiendo tu columna en ejercicios pesados como la sentadilla o el peso muerto.</p>

      <h2>La conexión Mente-Músculo</h2>
      <p>El mayor error en la espalda es tirar con los bíceps. Para evitarlo, visualiza tus escápulas juntándose en cada repetición. Si no sientes el "mordisco" en la espalda al final del movimiento, probablemente el peso sea demasiado alto y estés usando la inercia.</p>

    `
  },
  {
    id: 2,
    titulo: "Proteína: ¿Cuánta necesitas?",
    resumen: "Resolvemos tus dudas sobre el suplemento más popular...",
    categoria: "nutricion",
    imagen: "imagenes/entrada2.webp",
    fecha: "15 de Abril, 2026",
    autor: "JaceFit",
    contenido: `
     <p class="intro">La proteína es el macronutriente estrella en el mundo del fitness, pero existe mucha confusión sobre su consumo real y sus efectos en el cuerpo.</p>
      <p>No necesitas vivir a base de batidos, pero sí asegurar un aporte mínimo para reparar tus fibras musculares tras el entrenamiento y mantener tu sistema inmunológico fuerte.</p>
      
      <h2>¿Cuál es la cantidad ideal?</h2>
      <p>La recomendación general de la OMS es de 0.8g por kilo, pero esto es para personas sedentarias. Para quienes entrenamos, los rangos cambian:</p>
      <ul>
        <li><strong>Mantenimiento/Ganancia:</strong> 1.6g a 2.2g por kg de peso corporal.</li>
        <li><strong>Déficit calórico (Definición):</strong> 2.2g a 2.5g por kg (para proteger la masa muscular).</li>
      </ul>
      
      <div class="consejo"><strong>💡 Consejo JaceFit:</strong> Prioriza siempre la comida real (huevos, pollo, legumbres) antes de recurrir a los suplementos. Usa el batido solo por comodidad o falta de tiempo.</div>

      <h2>Calidad y Valor Biológico</h2>
      <p>No todas las proteínas son iguales. El cuerpo absorbe mejor las de origen animal (suero de leche, huevo, carnes) debido a su perfil completo de aminoácidos esenciales.</p>
      <p>Si eres vegano, combina fuentes como <strong>arroz y lentejas</strong> para obtener una proteína completa y llegar a tus requerimientos.</p>

      <h2>El mito del daño renal</h2>
      <p>Muchos temen que "mucha proteína daña los riñones". La evidencia científica actual demuestra que, en personas sanas, un consumo elevado de proteína no afecta la función renal. Eso sí, ¡mantente siempre bien hidratado!</p>

      <h2>Distribución a lo largo del día</h2>
      <p>Más que la famosa "ventana anabólica" de 30 minutos, lo que realmente importa es el total diario. Sin embargo, para optimizar la <strong>síntesis proteica</strong>, intenta ingerir entre 20g y 40g de proteína por comida cada 3 o 4 horas.</p>

    `
  },
  {
    id: 3,
    titulo: "Movilidad articular: Tu seguro de vida",
    resumen: "Evita lesiones y mejora tu rango de movimiento hoy...",
    categoria: "salud",
    imagen: "imagenes/entrada3.webp",
    fecha: "18 de Abril, 2026",
    autor: "JaceFit",
    contenido: `
    <p class="intro">Muchos atletas tienen la fuerza de un toro pero la movilidad de una estatua. En el mundo del fitness, esto es una receta directa para la lesión a largo plazo.</p>
      
      <h2>Flexibilidad vs Movilidad: La gran diferencia</h2>
      <p>Es común confundirlas, pero son conceptos distintos. La flexibilidad es la capacidad pasiva de un músculo para estirarse (como cuando alguien te empuja la pierna). La <strong>movilidad</strong> es la capacidad activa de controlar una articulación en todo su rango de movimiento mediante la fuerza muscular.</p>

      <h2>Los "Tres Grandes" puntos de bloqueo</h2>
      <p>Para la mayoría de los que entrenan pesas, hay tres zonas que limitan el progreso si no se trabajan:</p>
      <ul>
        <li><strong>Tobillos:</strong> Una mala dorsiflexión impide hacer sentadillas profundas.</li>
        <li><strong>Caderas:</strong> La falta de movilidad aquí causa que la espalda baja compense y sufra dolor.</li>
        <li><strong>Columna Torácica:</strong> Si no puedes extender la zona media de la espalda, tus hombros estarán en riesgo en cualquier press militar.</li>
      </ul>

      <h2>Rutina diaria de 5 minutos</h2>
      <p>No necesitas sesiones de una hora. Incorporar ejercicios como las rotaciones de cadera (90/90), el "cat-cow" para la salud vertebral y el "world’s greatest stretch" antes de tocar una pesa cambiará tu rendimiento por completo.</p>
      
      <div class="consejo"><strong>💡 Consejo JaceFit:</strong> Una mejor movilidad en el tobillo te permitirá bajar mucho más en tus sentadillas sin levantar los talones, transfiriendo la fuerza directamente a tus cuádriceps.</div>

      <h2>Beneficios en la ganancia de músculo</h2>
      <p>¿Sabías que a mayor rango de movimiento, mayor reclutamiento de fibras? Si tu movilidad te permite bajar más en un press de banca o una zancada, estarás estimulando más tejido muscular en cada repetición. La movilidad no es solo salud, es <strong>hipertrofia eficiente</strong>.</p>

    `
  },
  {
    id: 4,
    titulo: "7 ejercicios para entrenar en pareja",
    resumen: "Entrenar con un amigo lo hace todo más divertido...",
    categoria: "entrenamiento",
    imagen: "imagenes/entrada4.webp",
    fecha: "20 de Abril, 2026",
    autor: "JaceFit",
    contenido: `
    <p class="intro">Entrenar acompañado no solo aumenta la motivación, sino que mejora la adherencia al plan a largo plazo. Aquí tienes formas creativas de usar a tu compañero como "resistencia" y apoyo.</p>
      
      <h2>1. Sentadillas enfrentados</h2>
      <p>Sujetaos de las manos y bajad a la vez. Esto permite sentarse más atrás de lo normal, mejorando la profundidad de la sentadilla sin perder el equilibrio.</p>

      <h2>2. Plancha con choque de manos</h2>
      <p>En posición de plancha abdominal frente a frente, chocad la mano derecha y luego la izquierda. El reto es mantener el core estable y evitar que la cadera baile al quedar sobre tres apoyos.</p>
      
      <h2>3. Flexiones con "High Five"</h2>
      <p>Realizad una flexión al unísono y, al subir, chocad la mano de forma cruzada. Esto añade un componente explosivo y de coordinación que hace el ejercicio mucho más dinámico.</p>

      <h2>4. Zancadas con pase de balón</h2>
      <p>Mientras hacéis zancadas (lunges) en paralelo o uno frente al otro, pasaos un balón medicinal o una mancuerna. El peso extra y el giro del torso trabajarán tus oblicuos al máximo.</p>

      <h2>5. Carretilla humana</h2>
      <p>Un clásico que nunca falla para trabajar hombros y core. Uno sujeta los tobillos mientras el otro camina con las manos. ¡Cambio de roles tras 10 metros!</p>

      <h2>6. Abdominales con lanzamiento de piernas</h2>
      <p>Uno tumbado boca arriba sujeta los tobillos del que está de pie. Al subir las piernas, el compañero las lanza hacia abajo o hacia los lados, obligando al que está en el suelo a frenar el impacto con el abdomen.</p>

      <h2>7. El "Espejo" de agilidad</h2>
      <p>Colocaos frente a frente en posición de sentadilla isométrica. Uno realiza movimientos laterales rápidos y el otro debe imitarlo al instante. Es ideal para terminar el entrenamiento con un pico de intensidad cardiovascular.</p>
      
      <div class="consejo"><strong>💡 Consejo JaceFit:</strong> La competición sana ayuda a sacar un par de repeticiones extra, ¡pero aseguraos de mantener la técnica perfecta para evitar tirones innecesarios!</div>

      <h2>¿Por qué entrenar en pareja?</h2>
      <p>La ciencia lo llama el <strong>Efecto Köhler</strong>: las personas rinden más cuando forman parte de un grupo o pareja que cuando están solas. Tener a alguien que te anime en la última serie puede marcar la diferencia entre estancarse o progresar.</p>
    `
  },
  {
    id: 5,
    titulo: "Snacks saludables para el pre-entreno",
    resumen: "Qué comer para tener energía sin sentir pesadez...",
    categoria: "nutricion",
    imagen: "imagenes/entrada5.webp",
    fecha: "22 de Abril, 2026",
    autor: "JaceFit",
    contenido: `
    <p class="intro">Ir al gimnasio con el estómago vacío puede provocarte mareos o falta de fuerza, pero ir demasiado lleno desviará la sangre a tu estómago en lugar de a tus músculos.</p>
      
      <h2>El combustible ideal: Hidratos de absorción rápida</h2>
      <p>Antes de entrenar necesitas glucosa disponible en sangre. Opta por alimentos bajos en fibra y fáciles de digerir:</p>
      <ul>
        <li><strong>Fruta:</strong> Un plátano maduro es el rey. Aporta potasio y azúcares naturales de absorción veloz.</li>
        <li><strong>Cereales:</strong> Una tostada de pan blanco con miel o mermelada, o un pequeño bol de arroz inflado.</li>
        <li><strong>Dátiles:</strong> Dos o tres dátiles son auténticas "bombas" de energía natural comprimida.</li>
      </ul>

      <h2>¿Qué evitar antes de darle a los hierros?</h2>
      <p>Las grasas y el exceso de fibra son tus enemigos en este momento. Alimentos como el aguacate, los frutos secos en grandes cantidades o las legumbres ralentizan la digestión, lo que puede causar pesadez o reflujo durante el ejercicio intenso.</p>

      <h2>La importancia del "Timing"</h2>
      <p>No solo importa el <em>qué</em>, sino el <em>cuándo</em>. Sigue esta regla de oro:</p>
      <ul>
        <li><strong>Si comes 30-60 min antes:</strong> Snack ligero y líquido/semisólido (fruta, yogur desnatado).</li>
        <li><strong>Si comes 2-3 horas antes:</strong> Una comida completa con proteína (pollo, pavo) y carbohidratos complejos (arroz integral, pasta).</li>
      </ul>

      <div class="consejo"><strong>💡 Consejo JaceFit:</strong> Si te sientes muy cansado, un café solo (sin leche ni azúcar) 20 minutos antes de empezar potenciará tu enfoque y tu fuerza explosiva.</div>

      <h2>Hidratación: El snack olvidado</h2>
      <p>Ningún snack te salvará si estás deshidratado. Beber 500ml de agua en la hora previa al entrenamiento asegura que tus células tengan el medio adecuado para producir energía y que tus articulaciones estén bien lubricadas.</p>
      
      <h2>Ejemplo de "Combo Ganador"</h2>
      <p>Si buscas el pre-entreno perfecto hecho en casa: <strong>Tortita de arroz con un poco de crema de cacahuete (poca cantidad) y rodajas de plátano.</strong> Tienes el balance justo de energía inmediata y un toque de sabor.</p>
    `
  },
  {
    id: 6,
    titulo: "Calzado deportivo: ¿Importa lo que pisas?",
    resumen: "Elige las zapatillas correctas según tu entrenamiento...",
    categoria: "salud",
    imagen: "imagenes/entrada6.webp",
    fecha: "25 de Abril, 2026",
    autor: "JaceFit",
    contenido: `
     <p class="intro">¿Haces sentadillas pesadas con zapatillas de running con cámara de aire? Si la respuesta es sí, estás perdiendo estabilidad y arriesgando tus tobillos en cada repetición.</p>
      
      <h2>Suela plana y rígida para fuerza</h2>
      <p>Para ejercicios como peso muerto, sentadilla o press militar, necesitas una base firme que no se hunda. Imagina intentar levantar 100kg sobre un colchón; eso es lo que haces al usar cámaras de aire. El calzado de suela plana (como las clásicas Converse) o las específicas de halterofilia permiten una <strong>transferencia de fuerza directa</strong> desde el suelo.</p>

      <h2>Amortiguación: ¿Cuándo es necesaria?</h2>
      <p>La amortiguación no es "mala", simplemente tiene su lugar. Si tu entrenamiento incluye saltos al cajón, comba o correr en cinta, necesitas una suela que absorba el impacto para proteger tus rodillas y articulaciones del estrés repetitivo. En estos casos, busca calzado tipo <em>cross-training</em> que combine estabilidad lateral con algo de reactividad.</p>
      
      <div class="consejo"><strong>💡 Consejo JaceFit:</strong> Prueba a entrenar descalzo (o con calcetines) en ejercicios de pierna. Esto despierta los pequeños músculos estabilizadores del pie y mejora drásticamente la propiocepción.</div>

      <h2>El "Drop" y la movilidad</h2>
      <p>El 'drop' es la diferencia de altura entre el talón y la punta. Las zapatillas de halterofilia tienen un talón elevado que compensa la falta de movilidad de tobillo, permitiéndote bajar más en la sentadilla sin que se curve la espalda. Si eres un powerlifter o buscas profundidad máxima, un tacón rígido puede ser tu mejor aliado.</p>

      <h2>¿Cuándo jubilar tus zapatillas?</h2>
      <p>No esperes a que tengan agujeros. La estructura interna del calzado cede con el tiempo y el peso. Si entrenas 4-5 días a la semana con cargas altas, deberías revisar la suela cada 8-12 meses. Si notas que tu pie se vence hacia adentro o hacia afuera, es hora de un cambio por tu salud postural.</p>

      <h2>Resumen de elección según actividad:</h2>
      <ul>
        <li><strong>Powerlifting/Fuerza:</strong> Suela plana o calzado específico de levantamiento.</li>
        <li><strong>Crossfit/Híbrido:</strong> Zapatillas de cross-training (suela densa pero flexible).</li>
        <li><strong>Running/HIIT:</strong> Calzado con amortiguación y buena tracción.</li>
      </ul>
    `
  }
];
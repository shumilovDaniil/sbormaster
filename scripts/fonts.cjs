// Local, licensed fonts only. Extract known file names without writing archive paths.
const {execFileSync}=require('node:child_process');
const fs=require('node:fs');
const path=require('node:path');
const dir=path.resolve(__dirname,'../tema/fonts');
const names=['regular','medium','demi','bold'].map(style=>'avenirnextcyr-'+style+'.ttf')
    .concat(['regular','medium'].map(style=>'geometria_'+style+'.otf'));
const files=process.argv.slice(2);
if(!files.length){
 console.error('Укажите ZIP или файл шрифта после npm run fonts --');
 process.exit(1);
}
fs.mkdirSync(dir,{recursive:true});
for(const file of files){
 const source=path.resolve(file);
 const zipped=/\.zip$/i.test(file);
 const members=zipped?execFileSync('unzip',['-Z1',source],{encoding:'utf8'}).split(/\r?\n/):[source];
 let found=0;
 for(const name of names){
  const key=s=>path.basename(s).toLowerCase().replace(/[-_ ]/g,'');
  const match=members.find(s=>!s.startsWith('__MACOSX/')&&key(s)===key(name));
  if(!match)continue;
  const bytes=zipped?execFileSync('unzip',['-p',source,match],{maxBuffer:4194304}):fs.readFileSync(source);
  if(![0x4f54544f,0x00010000].includes(bytes.readUInt32BE()))throw Error('Некорректный шрифт '+name);
  fs.writeFileSync(path.join(dir,name),bytes);
  console.log('Подключён',name);
  found++;
 }
 if(!found){console.error('Не найдены подходящие шрифты:',file);process.exitCode=1}
}
for(const name of names)if(!fs.existsSync(path.join(dir,name)))console.warn('Запасной шрифт для',name);

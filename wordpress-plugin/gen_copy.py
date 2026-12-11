import re, json, glob, os
R='/home/claude/sajmedia/resources'
def clean(t): return re.sub(r'\s*\((?:APPROVED|DRAFT)[^)]*\)','',t).strip()
def paras(block):
    return [p.strip() for p in re.split(r'\n\s*\n', block.strip()) if p.strip()]

# service pages
keymap={'01':'hvac','02':'plumbing','03':'electrical','04':'roofing','05':'landscaping','06':'cleaning','07':'pest','08':'painting','09':'exterior','10':'flooring','11':'garage','12':'drain',
        '13':'local-seo','14':'gbp','15':'reviews','16':'citations','17':'cwd','18':'hosting','19':'rra'}
svc={}
for f in sorted(glob.glob(R+'/service-pages/*.md')):
    n=os.path.basename(f)[:2]; s=open(f).read()
    h1=clean(re.search(r'^# (.*)$',s,re.M).group(1))
    sub=re.search(r'^Subhead: (.*)$',s,re.M).group(1).strip()
    body=s.split('\nSEO\n')[0]
    seo=s.split('\nSEO\n')[1]
    title=re.search(r'- Title: (.*)',seo).group(1).strip(); meta=re.search(r'- Meta: (.*)',seo).group(1).strip()
    parts=re.split(r'^## ',body,flags=re.M)[1:]
    secs=[];faqh='';faqs=[]
    for p in parts:
        head,rest=p.split('\n',1)
        if head.startswith('Frequently Asked Questions'):
            faqh=head.strip()
            for q in re.split(r'^### ',rest,flags=re.M)[1:]:
                qh,qa=q.split('\n',1); faqs.append([qh.strip(),paras(qa)])
        else: secs.append([head.strip(),paras(rest)])
    assert len(secs)==5 and len(faqs)==5,(f,len(secs),len(faqs))
    svc[keymap[n]]={'h1':h1,'sub':sub,'sections':secs,'faq_title':faqh,'faqs':faqs,'title':title,'meta':meta}

# category pages + homepage descriptions from copy.md
c=open(R+'/copy.md').read()
def block(start,end=None):
    i=c.index(start); j=c.index(end,i+len(start)) if end else len(c); return c[i:j]
home_desc={}
hb=block('## Our Services','## Page 2')
for p in re.split(r'^### ',hb,flags=re.M)[1:]:
    head,rest=p.split('\n',1)
    rest=rest.split('\nNotes:')[0]
    link=re.search(r'^Link: (.*)$',rest,re.M).group(1).strip()
    rest=re.sub(r'^Link: .*$','',rest,flags=re.M)
    home_desc[head.strip()]={'paras':paras(rest)[:2],'link':link}
cats={}
for key,start,end in [('hsm','## Page 2.','## Page 15.'),('im','## Page 15.','## Page 20.'),('web','## Page 20.','## Page 23.'),('mc','## Page 23.','## Notes on the category pages')]:
    b=block(start,end)
    h1=re.search(r'^H1: (.*)$',b,re.M).group(1).strip()
    hook=re.search(r'^Hook: (.*)$',b,re.M).group(1).strip()
    title=re.search(r'- Title: (.*)',b).group(1).strip(); meta=re.search(r'- Meta: (.*)',b).group(1).strip()
    pre=b.split('\nSEO\n')[0]
    h3s=re.split(r'^### ',pre,flags=re.M)[1:]
    intro_h,intro=h3s[0].split('\n',1)
    intro=re.split(r'^#### ',intro,flags=re.M)[0]
    rest='\n'.join(h3s[1:]) if len(h3s)>1 else h3s[0]
    descs=[]
    for d in re.split(r'^#### ',pre,flags=re.M)[1:]:
        dh,db=d.split('\n',1); db=re.split(r'^### ',db,flags=re.M)[0]
        descs.append([dh.strip(),paras(db)])
    list_h = 'Pick your trade' if key=='hsm' else ''
    cats[key]={'h1':h1,'hook':hook,'intro_h':intro_h.strip(),'intro':paras(intro),'list_h':list_h,'descs':descs,'title':title,'meta':meta}

# location pages (resources/location-pages.md)
towns={}
lp=open(R+'/location-pages.md').read()
for blk in re.split(r'^## PAGE: ',lp,flags=re.M)[1:]:
    slug=blk.split('\n',1)[0].strip()
    g=lambda k: re.search(r'^'+k+r': (.*)$',blk,re.M).group(1).strip()
    body,seo=blk.split('\nSEO\n')
    seo=seo.split('\n---')[0]
    proof=[re.match(r'- \*\*(.*?)\*\*\s*(.*)',l).groups() for l in re.search(r'^Proof:\n((?:- .*\n)+)',body,re.M).group(1).strip().split('\n')]
    rows=[];extra=[]
    for p in re.split(r'^### ',body,flags=re.M)[1:]:
        h,rest=p.split('\n',1); ps=paras(rest)
        (rows if len(rows)<4 else extra).append([h.strip(),ps])
    towns[slug]={'h1':g('H1'),'hero':[g('Hero 1'),g('Hero 2')],'intro_h':g('Intro H2'),'intro':g('Intro'),'proof':[list(x) for x in proof],
        'rows':rows,'extra':extra,'title':re.search(r'- Title: (.*)',seo).group(1).strip(),'meta':re.search(r'- Meta: (.*)',seo).group(1).strip(),
        'name':g('H1').replace('Marketing Agency in ','').replace(', SD','')}
    assert len(rows)==4 and len(extra)==4,(slug,len(rows),len(extra))
out={'services':svc,'cats':cats,'home_desc':home_desc,'towns':towns}
s=json.dumps(out,ensure_ascii=False,indent=1)
assert '—' not in s and '–' not in s
open('/home/claude/saj/build2/sajmedia-site/content/copy.json','w').write(s)
print({k:len(v['descs']) for k,v in cats.items()}, len(svc), list(home_desc))
print(cats['hsm']['intro_h'], cats['hsm']['intro'][:1])

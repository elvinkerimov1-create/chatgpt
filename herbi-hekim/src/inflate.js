function inf(d){var p=0,b=0,c=0,o=new Uint8Array(d.length*5),n=0;
function E(k){if(n+k>o.length){var t=new Uint8Array(Math.max(o.length*2,n+k));t.set(o);o=t;}}
function B(k){while(c<k){b|=d[p++]<<c;c+=8;}var v=b&((1<<k)-1);b>>>=k;c-=k;return v;}
function H(l,m){var C=new Uint16Array(16),S=new Uint16Array(m),O=new Uint16Array(16),i;for(i=0;i<m;i++)C[l[i]]++;C[0]=0;for(i=1;i<16;i++)O[i]=O[i-1]+C[i-1];for(i=0;i<m;i++)if(l[i])S[O[l[i]]++]=i;return{c:C,s:S};}
function D(h){var code=0,f=0,x=0;for(var L=1;L<16;L++){code|=B(1);var k=h.c[L];if(code<f+k)return h.s[x+code-f];x+=k;f+=k;f<<=1;code<<=1;}throw 0;}
var LB=[3,4,5,6,7,8,9,10,11,13,15,17,19,23,27,31,35,43,51,59,67,83,99,115,131,163,195,227,258],LE=[0,0,0,0,0,0,0,0,1,1,1,1,2,2,2,2,3,3,3,3,4,4,4,4,5,5,5,5,0],
DB=[1,2,3,4,5,7,9,13,17,25,33,49,65,97,129,193,257,385,513,769,1025,1537,2049,3073,4097,6145,8193,12289,16385,24577],DE=[0,0,0,0,1,1,2,2,3,3,4,4,5,5,6,6,7,7,8,8,9,9,10,10,11,11,12,12,13,13],
OR=[16,17,18,0,8,7,9,6,10,5,11,4,12,3,13,2,14,1,15];
var fl=new Uint8Array(288),i;for(i=0;i<288;i++)fl[i]=i<144?8:i<256?9:i<280?7:8;var FL=H(fl,288),fd=new Uint8Array(30).fill(5),FD=H(fd,30);
var last;do{last=B(1);var t=B(2);
 if(t===0){b=0;c=0;var len=d[p]|d[p+1]<<8;p+=4;E(len);o.set(d.subarray(p,p+len),n);n+=len;p+=len;continue;}
 var lt,dt;
 if(t===1){lt=FL;dt=FD;}else{var hl=B(5)+257,hd=B(5)+1,hc=B(4)+4,cl=new Uint8Array(19);for(i=0;i<hc;i++)cl[OR[i]]=B(3);var ch=H(cl,19),ls=new Uint8Array(hl+hd);
  for(i=0;i<hl+hd;){var s=D(ch);if(s<16)ls[i++]=s;else{var r,v=0;if(s===16){v=ls[i-1];r=3+B(2);}else if(s===17)r=3+B(3);else r=11+B(7);while(r--)ls[i++]=v;}}
  lt=H(ls.subarray(0,hl),hl);dt=H(ls.subarray(hl),hd);}
 for(;;){var y=D(lt);if(y<256){E(1);o[n++]=y;}else if(y===256)break;else{y-=257;var L=LB[y]+B(LE[y]),z=D(dt),q=DB[z]+B(DE[z]);E(L);for(var j=0;j<L;j++){o[n]=o[n-q];n++;}}}
}while(!last);return o.subarray(0,n);}

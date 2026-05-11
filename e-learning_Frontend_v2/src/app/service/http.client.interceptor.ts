import {HttpEvent, HttpHandler, HttpInterceptor, HttpRequest} from '@angular/common/http';
import {Injectable} from '@angular/core';
import {Observable, throwError} from 'rxjs';
import {catchError} from 'rxjs/operators';
import {Router} from '@angular/router';
import {AccountService} from './AccountService';
import {ToastrcustomService} from './toastrcustom';

@Injectable()
export class HttpClientInterceptor implements HttpInterceptor {
  constructor(private accountService: AccountService, private router: Router, private toast: ToastrcustomService) {}

  intercept(request: HttpRequest<any>, next: HttpHandler): Observable<HttpEvent<any>> {
    let authreq = this.AddTokenheader(request);

    return next.handle(authreq).pipe(
      catchError((errordata) => {
        if (errordata.status === 401) {
          this.toast.showError('Có lỗi xảy ra, xin tải lại !!!');
        }
        return throwError(errordata);
      }),
    );
  }

  AddTokenheader(request: HttpRequest<any>) {
    const userInfo = this.accountService.getUserInfo();
    
    if (!userInfo) {
      return request;
    }
    return request.clone({setHeaders: {Authorization: 'Bearer ' + userInfo.token}});
  }
}
